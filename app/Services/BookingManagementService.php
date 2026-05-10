<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BookingManagementService
{
    public function getPaginatedByBarbershop(int $barbershopId, ?string $bookingCode = null, int $perPage = 10): LengthAwarePaginator
    {
        return Booking::query()
            ->forBarbershop($barbershopId)
            ->when(filled($bookingCode), function ($query) use ($bookingCode) {
                $query->where('booking_code', 'like', '%'.trim((string) $bookingCode).'%');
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

            $booking->update($data);
            $this->syncItems($booking, $items);

            return $booking->refresh()->load(['customer:id,name', 'staff:id,name', 'items']);
        });
    }

    public function delete(Booking $booking): void
    {
        $booking->delete();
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
