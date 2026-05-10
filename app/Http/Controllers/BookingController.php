<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Services\BookingManagementService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingManagementService $bookingManagementService
    ) {
    }

    public function index(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);
        $bookingCode = $request->filled('booking_code')
            ? trim((string) $request->query('booking_code'))
            : null;

        return view('booking.index', [
            'bookings' => $this->bookingManagementService->getPaginatedByBarbershop($barbershopId, $bookingCode),
            'summary' => $this->bookingManagementService->getSummaryByBarbershop($barbershopId),
            'filters' => [
                'booking_code' => $bookingCode,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        return view('booking.create', [
            'customers' => $this->getCustomerOptions($barbershopId),
            'staffs' => $this->getStaffOptions($barbershopId),
            'services' => $this->getServiceOptions($barbershopId),
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->ensureBookingInCurrentBarbershop($request, $booking);
        $booking->loadMissing(['customer:id,name', 'staff:id,name', 'items']);

        return view('booking.show', [
            'booking' => $booking,
        ]);
    }

    public function updatePayment(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureBookingInCurrentBarbershop($request, $booking);

        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['unpaid', 'paid'])],
            'payment_method' => ['nullable', Rule::in(['cash', 'qris', 'debit'])],
            'cash_received' => ['nullable', 'numeric', 'min:0'],
        ]);

        $paymentStatus = (string) $validated['payment_status'];
        $paymentMethod = isset($validated['payment_method']) ? (string) $validated['payment_method'] : null;
        $cashReceived = isset($validated['cash_received']) ? (float) $validated['cash_received'] : null;
        $totalAmount = (float) $booking->total_amount;

        if ($paymentStatus === 'unpaid') {
            $booking->update([
                'payment_status' => 'unpaid',
                'payment_method' => null,
                'cash_received' => null,
                'change_amount' => 0,
                'paid_at' => null,
            ]);

            return back()->with('success', 'Status pembayaran diubah menjadi belum dibayar.');
        }

        if (! $paymentMethod) {
            throw ValidationException::withMessages([
                'payment_method' => 'Metode pembayaran wajib dipilih untuk status lunas.',
            ]);
        }

        $payload = [
            'payment_status' => 'paid',
            'payment_method' => $paymentMethod,
            'paid_at' => $booking->paid_at ?? now(),
            'status' => 'completed',
            'completed_at' => $booking->completed_at ?? now(),
        ];

        if ($paymentMethod === 'cash') {
            if ($cashReceived === null) {
                throw ValidationException::withMessages([
                    'cash_received' => 'Uang tunai masuk wajib diisi untuk pembayaran tunai.',
                ]);
            }

            if ($cashReceived < $totalAmount) {
                throw ValidationException::withMessages([
                    'cash_received' => 'Uang tunai masuk tidak boleh kurang dari total bayar.',
                ]);
            }

            $payload['cash_received'] = $cashReceived;
            $payload['change_amount'] = round($cashReceived - $totalAmount, 2);
        } else {
            $payload['cash_received'] = null;
            $payload['change_amount'] = 0;
        }

        $booking->update($payload);

        return back()->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['barbershop_id'] = $this->resolveBarbershopId($request);

        $this->bookingManagementService->create($validated);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit(Request $request, Booking $booking): View
    {
        $this->ensureBookingInCurrentBarbershop($request, $booking);
        $barbershopId = $this->resolveBarbershopId($request);
        $booking->loadMissing('items');

        return view('booking.edit', [
            'booking' => $booking,
            'customers' => $this->getCustomerOptions($barbershopId),
            'staffs' => $this->getStaffOptions($barbershopId),
            'services' => $this->getServiceOptions($barbershopId),
        ]);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->ensureBookingInCurrentBarbershop($request, $booking);

        $validated = $request->validated();
        $validated['barbershop_id'] = $booking->barbershop_id;

        $this->bookingManagementService->update($booking, $validated);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Data booking berhasil diperbarui.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureBookingInCurrentBarbershop($request, $booking);

        $this->bookingManagementService->delete($booking);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Data booking berhasil dihapus.');
    }

    public function availableStaff(Request $request): JsonResponse
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $validated = $request->validate([
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'exclude_booking_id' => [
                'nullable',
                'integer',
                Rule::exists('bookings', 'id')->where(fn ($query) => $query->where('barbershop_id', $barbershopId)),
            ],
        ]);

        $availableStaffs = $this->getAvailableStaffOptions(
            $barbershopId,
            (string) $validated['booking_date'],
            (string) $validated['booking_time'],
            (int) $validated['duration_minutes'],
            isset($validated['exclude_booking_id']) ? (int) $validated['exclude_booking_id'] : null
        );

        return response()->json([
            'staffs' => $availableStaffs
                ->map(fn (Staff $staff): array => [
                    'id' => $staff->id,
                    'name' => $staff->name,
                ])
                ->values()
                ->all(),
        ]);
    }

    private function resolveBarbershopId(Request $request): int
    {
        return (int) ($request->user()->barbershop_id ?? 1);
    }

    private function ensureBookingInCurrentBarbershop(Request $request, Booking $booking): void
    {
        abort_if(
            $booking->barbershop_id !== $this->resolveBarbershopId($request),
            404
        );
    }

    private function getCustomerOptions(int $barbershopId)
    {
        return Customer::query()
            ->forBarbershop($barbershopId)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function getStaffOptions(int $barbershopId)
    {
        return Staff::query()
            ->forBarbershop($barbershopId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function getServiceOptions(int $barbershopId)
    {
        return Service::query()
            ->forBarbershop($barbershopId)
            ->orderBy('service_name')
            ->get(['id', 'service_name', 'price', 'duration_minutes']);
    }

    private function getAvailableStaffOptions(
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
            ->whereIn('status', ['pending', 'in_progress', 'completed'])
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
}
