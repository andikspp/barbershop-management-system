<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingManagementService
{
    public function getPaginatedByBarbershop(int $barbershopId, ?string $bookingCode = null, int $perPage = 10): LengthAwarePaginator
    {
        return Booking::query()
            ->forBarbershop($barbershopId)
            ->when(filled($bookingCode), function ($query) use ($bookingCode) {
                $query->whereLike('booking_code', '%'.trim((string) $bookingCode).'%');
            })
            ->with(['customer:id,name', 'staff:id,name'])
            ->orderByDesc('booking_date')
            ->orderByDesc('booking_time')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array{today_total:int, pending:int, in_progress:int, completed:int}
     */
    public function getSummaryByBarbershop(int $barbershopId): array
    {
        $todayBaseQuery = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', today());

        $todayTotal = (clone $todayBaseQuery)->count();
        $pending = (clone $todayBaseQuery)->where('status', 'pending')->count();
        $inProgress = (clone $todayBaseQuery)->where('status', 'in_progress')->count();
        $completed = (clone $todayBaseQuery)->where('status', 'completed')->count();

        return [
            'today_total' => $todayTotal,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'completed' => $completed,
        ];
    }

    public function create(array $data): Booking
    {
        return DB::transaction(function () use ($data): Booking {
            $items = $data['items'] ?? [];
            unset($data['items']);

            $this->ensureStaffIsAvailable($data);

            $data['booking_code'] = $this->generateBookingCode(
                (int) $data['barbershop_id'],
                (string) $data['booking_date']
            );

            $booking = Booking::create($data);
            $this->syncItems($booking, $items);

            return $booking->refresh()->load(['customer:id,name', 'staff:id,name', 'items']);
        });
    }

    public function update(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data): Booking {
            $items = $data['items'] ?? [];
            unset($data['items']);

            // Baca ulang dengan lock supaya tidak memakai status pembayaran yang sudah basi.
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            $this->ensurePaidTotalIsUnchanged($booking, $data);

            if ($this->occupiesDifferentSlot($booking, $data)) {
                $this->ensureStaffIsAvailable($data, $booking->id);
            }

            $booking->update($data);
            $this->syncItems($booking, $items);

            return $booking->refresh()->load(['customer:id,name', 'staff:id,name', 'items']);
        });
    }

    public function delete(Booking $booking): void
    {
        $booking->delete();
    }

    public function getAvailableStaff(
        int $barbershopId,
        string $bookingDate,
        string $bookingTime,
        int $durationMinutes,
        ?int $excludeBookingId = null
    ): Collection {
        $requestedStart = Carbon::createFromFormat('Y-m-d H:i', $bookingDate.' '.$bookingTime);
        $requestedEnd = $requestedStart->copy()->addMinutes($durationMinutes);

        if (! $requestedStart->isSameDay($requestedEnd)) {
            return collect();
        }

        $dayOfWeek = $requestedStart->dayOfWeek;
        $requestedStartTime = $requestedStart->format('H:i:s');
        $requestedEndTime = $requestedEnd->format('H:i:s');

        $staffs = Staff::query()
            ->forBarbershop($barbershopId)
            ->where('is_active', true)
            ->whereHas('schedules', function ($query) use ($dayOfWeek, $requestedStartTime, $requestedEndTime) {
                $query->where('day_of_week', $dayOfWeek)
                    ->where('is_working', true)
                    ->whereNotNull('start_time')
                    ->whereNotNull('end_time')
                    ->whereTime('start_time', '<=', $requestedStartTime)
                    ->whereTime('end_time', '>=', $requestedEndTime);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        if ($staffs->isEmpty()) {
            return $staffs;
        }

        $staffIds = $staffs->pluck('id');
        $occupiedBookings = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $bookingDate)
            ->whereIn('staff_id', $staffIds)
            ->where('status', '!=', 'cancelled')
            ->when($excludeBookingId, fn ($query) => $query->whereKeyNot($excludeBookingId))
            ->get([
                'staff_id',
                'booking_time',
                'total_duration_minutes',
            ]);

        $busyStaffIds = $occupiedBookings
            ->filter(function (Booking $booking) use ($bookingDate, $requestedStart, $requestedEnd): bool {
                $existingStart = Carbon::parse($bookingDate.' '.substr((string) $booking->booking_time, 0, 8));
                $existingDuration = max((int) $booking->total_duration_minutes, 1);
                $existingEnd = $existingStart->copy()->addMinutes($existingDuration);

                return $existingStart < $requestedEnd && $existingEnd > $requestedStart;
            })
            ->pluck('staff_id')
            ->map(fn ($id) => (int) $id)
            ->unique();

        return $staffs->reject(fn (Staff $staff) => $busyStaffIds->contains((int) $staff->id))->values();
    }

    /**
     * Tolak kapster yang bentrok atau di luar jadwal. Harus dipanggil di dalam transaksi:
     * lock pada baris kapster membuat dua penyimpanan bersamaan diproses bergantian.
     */
    private function ensureStaffIsAvailable(array $data, ?int $excludeBookingId = null): void
    {
        $staffId = (int) ($data['staff_id'] ?? 0);

        if ($staffId === 0 || $data['status'] === 'cancelled') {
            return;
        }

        Staff::query()->whereKey($staffId)->lockForUpdate()->first();

        $isAvailable = $this->getAvailableStaff(
            (int) $data['barbershop_id'],
            Carbon::parse($data['booking_date'])->toDateString(),
            (string) $data['booking_time'],
            max((int) $data['total_duration_minutes'], 1),
            $excludeBookingId
        )->contains('id', $staffId);

        if (! $isAvailable) {
            throw ValidationException::withMessages([
                'staff_id' => 'Kapster tidak tersedia pada jam tersebut karena bentrok dengan booking lain atau di luar jadwal kerja.',
            ]);
        }
    }

    /**
     * Booking lama tetap bisa diedit (misalnya catatan atau status) tanpa dicek ulang
     * selama kapster dan waktunya tidak berubah.
     */
    private function occupiesDifferentSlot(Booking $booking, array $data): bool
    {
        return $booking->status === 'cancelled'
            || (int) $booking->staff_id !== (int) ($data['staff_id'] ?? 0)
            || $booking->booking_date->toDateString() !== Carbon::parse($data['booking_date'])->toDateString()
            || substr((string) $booking->booking_time, 0, 5) !== (string) $data['booking_time']
            || $booking->total_duration_minutes !== (int) $data['total_duration_minutes'];
    }

    private function ensurePaidTotalIsUnchanged(Booking $booking, array $data): void
    {
        if ($booking->payment_status !== 'paid') {
            return;
        }

        if (round((float) $booking->total_amount, 2) !== round((float) $data['total_amount'], 2)) {
            throw ValidationException::withMessages([
                'total_amount' => 'Booking ini sudah lunas. Ubah status pembayaran menjadi Belum Dibayar dulu sebelum mengubah total.',
            ]);
        }
    }

    private function generateBookingCode(int $barbershopId, string $bookingDate): string
    {
        $dateSegment = Carbon::parse($bookingDate)->format('Ymd');
        $prefix = 'BK-'.$dateSegment.'-';
        $pattern = '/^BK-\d{8}-(\d+)$/';

        $existingCodes = Booking::query()
            ->withTrashed()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $bookingDate)
            ->where('booking_code', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('booking_code');

        $maxSequence = $existingCodes
            ->map(function (?string $code) use ($pattern): int {
                if (! is_string($code)) {
                    return 0;
                }

                if (! preg_match($pattern, $code, $matches)) {
                    return 0;
                }

                return (int) $matches[1];
            })
            ->max() ?? 0;

        return sprintf('%s%04d', $prefix, $maxSequence + 1);
    }

    private function syncItems(Booking $booking, array $items): void
    {
        $serviceIds = collect($items)
            ->pluck('service_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $services = Service::query()
            ->forBarbershop($booking->barbershop_id)
            ->whereIn('id', $serviceIds)
            ->get(['id', 'service_name'])
            ->keyBy('id');

        $payloads = collect($items)->map(function (array $item) use ($services): array {
            $serviceId = (int) $item['service_id'];
            $qty = (int) $item['qty'];
            $price = (float) $item['price'];

            return [
                'service_id' => $serviceId,
                'service_name_snapshot' => $services->get($serviceId)?->service_name ?? 'Unknown Service',
                'duration_minutes' => (int) $item['duration_minutes'],
                'price' => $price,
                'qty' => $qty,
                'line_total' => $price * $qty,
            ];
        })->all();

        $booking->items()->delete();
        $booking->items()->createMany($payloads);
    }
}
