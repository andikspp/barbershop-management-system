<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $barbershopId = (int) ($request->user()->barbershop_id ?? 1);
        $today = Carbon::today();
        $yesterday = $today->copy()->subDay();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();
        $lastMonthStart = $monthStart->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $monthStart->copy()->subMonth()->endOfMonth();

        $todayBookingCount = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $today)
            ->count();

        $yesterdayBookingCount = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $yesterday)
            ->count();

        $todayRevenue = (float) Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $yesterdayRevenue = (float) Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $yesterday)
            ->where('status', 'completed')
            ->sum('total_amount');

        $customerNewMonth = Customer::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $totalStaff = Staff::query()
            ->forBarbershop($barbershopId)
            ->count();

        $todayDayOfWeek = $today->dayOfWeek;

        $queueBookings = Booking::query()
            ->forBarbershop($barbershopId)
            ->with(['customer:id,name', 'staff:id,name', 'items:id,booking_id,service_name_snapshot'])
            ->whereDate('booking_date', $today)
            ->whereIn('status', ['in_progress', 'pending'])
            ->orderByRaw("CASE WHEN status = 'in_progress' THEN 0 ELSE 1 END")
            ->orderBy('booking_time')
            ->limit(6)
            ->get();

        $queueItems = $queueBookings->values()->map(function (Booking $booking, int $index): array {
            $serviceText = $booking->items
                ->pluck('service_name_snapshot')
                ->filter()
                ->unique()
                ->take(2)
                ->implode(' + ');

            if ($serviceText === '') {
                $serviceText = '-';
            }

            return [
                'number' => $index + 1,
                'customer_name' => $booking->customer_name ?: ($booking->customer?->name ?? '-'),
                'service_text' => $serviceText,
                'staff_name' => $booking->staff?->name ?? '-',
                'status' => (string) $booking->status,
                'time' => substr((string) $booking->booking_time, 0, 5),
            ];
        });

        $todayBookings = Booking::query()
            ->forBarbershop($barbershopId)
            ->with(['customer:id,name', 'staff:id,name', 'items:id,booking_id,service_name_snapshot'])
            ->whereDate('booking_date', $today)
            ->orderBy('booking_time')
            ->limit(10)
            ->get()
            ->map(function (Booking $booking): array {
                $serviceText = $booking->items
                    ->pluck('service_name_snapshot')
                    ->filter()
                    ->unique()
                    ->take(2)
                    ->implode(' + ');

                return [
                    'time' => substr((string) $booking->booking_time, 0, 5),
                    'customer_name' => $booking->customer_name ?: ($booking->customer?->name ?? '-'),
                    'service_text' => $serviceText !== '' ? $serviceText : '-',
                    'staff_name' => $booking->staff?->name ?? '-',
                    'status' => (string) $booking->status,
                ];
            });

        $popularServicesRaw = BookingItem::query()
            ->select('booking_items.service_name_snapshot', DB::raw('SUM(booking_items.qty) as total_qty'))
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('bookings.barbershop_id', $barbershopId)
            ->whereNull('bookings.deleted_at')
            ->whereBetween('bookings.booking_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->whereIn('bookings.status', ['pending', 'in_progress', 'completed'])
            ->groupBy('booking_items.service_name_snapshot')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $maxServiceQty = (int) ($popularServicesRaw->max('total_qty') ?? 0);
        $popularServices = $popularServicesRaw->map(function ($row) use ($maxServiceQty): array {
            $count = (int) $row->total_qty;
            $pct = $maxServiceQty > 0 ? (int) round(($count / $maxServiceQty) * 100) : 0;

            return [
                'name' => (string) $row->service_name_snapshot,
                'count' => $count,
                'pct' => $pct,
            ];
        });

        $busyBookingsByStaff = Booking::query()
            ->forBarbershop($barbershopId)
            ->with('customer:id,name')
            ->whereDate('booking_date', $today)
            ->where('status', 'in_progress')
            ->whereNotNull('staff_id')
            ->get()
            ->keyBy('staff_id');

        $handledCountsByStaff = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereDate('booking_date', $today)
            ->whereNotNull('staff_id')
            ->select('staff_id', DB::raw('COUNT(*) as total'))
            ->groupBy('staff_id')
            ->pluck('total', 'staff_id');

        $staffStatuses = Staff::query()
            ->forBarbershop($barbershopId)
            ->with(['schedules' => function ($query) use ($todayDayOfWeek) {
                $query->where('day_of_week', $todayDayOfWeek);
            }])
            ->orderBy('name')
            ->get(['id', 'name', 'is_active'])
            ->map(function (Staff $staff) use ($busyBookingsByStaff, $handledCountsByStaff): array {
                $busyBooking = $busyBookingsByStaff->get($staff->id);
                $todaySchedule = $staff->schedules->first();
                $isScheduledToday = (bool) ($todaySchedule?->is_working)
                    && filled($todaySchedule?->start_time)
                    && filled($todaySchedule?->end_time);

                if (! $isScheduledToday || ! $staff->is_active) {
                    $status = 'off';
                    $label = 'Libur';
                } elseif ($busyBooking) {
                    $status = 'busy';
                    $label = 'Sedang Melayani';
                } else {
                    $status = 'available';
                    $label = 'Tersedia';
                }

                return [
                    'name' => $staff->name,
                    'status' => $status,
                    'label' => $label,
                    'customer' => $busyBooking?->customer?->name,
                    'total' => (int) ($handledCountsByStaff[$staff->id] ?? 0),
                ];
            });

        $offStaff = $staffStatuses->where('status', 'off')->count();
        $activeStaff = max($totalStaff - $offStaff, 0);

        $monthlyRevenue = (float) Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->where('status', 'completed')
            ->sum('total_amount');

        $lastMonthRevenue = (float) Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$lastMonthStart->toDateString(), $lastMonthEnd->toDateString()])
            ->where('status', 'completed')
            ->sum('total_amount');

        $monthlyBookingCount = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $cancelledThisMonth = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->where('status', 'cancelled')
            ->count();

        $daysElapsed = max((int) $today->day, 1);
        $avgDailyRevenue = $monthlyRevenue / $daysElapsed;

        $bookingActivities = Booking::query()
            ->forBarbershop($barbershopId)
            ->with('customer:id,name')
            ->latest('updated_at')
            ->limit(8)
            ->get()
            ->map(function (Booking $booking): array {
                $title = match ($booking->status) {
                    'completed' => 'Booking selesai',
                    'in_progress' => 'Booking berlangsung',
                    'cancelled' => 'Booking dibatalkan',
                    default => 'Booking baru masuk',
                };

                $color = match ($booking->status) {
                    'completed' => 'green',
                    'cancelled' => 'red',
                    'in_progress' => 'blue',
                    default => 'blue',
                };

                return [
                    'color' => $color,
                    'title' => $title,
                    'desc' => ($booking->customer?->name ?? 'Tanpa Nama').' - '.$booking->booking_code,
                    'time' => $booking->updated_at?->diffForHumans() ?? '-',
                    'timestamp' => $booking->updated_at?->timestamp ?? 0,
                ];
            });

        $customerActivities = Customer::query()
            ->forBarbershop($barbershopId)
            ->latest('created_at')
            ->limit(4)
            ->get()
            ->map(function (Customer $customer): array {
                return [
                    'color' => 'purple',
                    'title' => 'Customer baru terdaftar',
                    'desc' => $customer->name.' telah ditambahkan ke sistem.',
                    'time' => $customer->created_at?->diffForHumans() ?? '-',
                    'timestamp' => $customer->created_at?->timestamp ?? 0,
                ];
            });

        $recentActivities = $this->mergeRecentActivities($bookingActivities, $customerActivities, 6);

        $canSeeMonthlyRevenue = (bool) $request->user()?->hasOwnerAccess();

        return view('dashboard', [
            'stats' => [
                'today_booking_count' => $todayBookingCount,
                'booking_delta' => $todayBookingCount - $yesterdayBookingCount,
                'today_revenue' => $todayRevenue,
                'yesterday_revenue' => $yesterdayRevenue,
                'customer_new_month' => $customerNewMonth,
                'active_staff' => $activeStaff,
                'total_staff' => $totalStaff,
                'off_staff' => $offStaff,
            ],
            'queueItems' => $queueItems,
            'todayBookings' => $todayBookings,
            'popularServices' => $popularServices,
            'staffStatuses' => $staffStatuses,
            'monthlySummary' => [
                // Omzet bulanan hanya untuk owner/superadmin; kasir tidak menerima angkanya sama sekali.
                'revenue' => $canSeeMonthlyRevenue ? $monthlyRevenue : null,
                'revenue_change_pct' => $canSeeMonthlyRevenue
                    ? $this->calculatePercentageChange($monthlyRevenue, $lastMonthRevenue)
                    : null,
                'booking_count' => $monthlyBookingCount,
                'avg_daily_revenue' => $canSeeMonthlyRevenue ? $avgDailyRevenue : null,
                'customer_new' => $customerNewMonth,
                'cancelled_count' => $cancelledThisMonth,
            ],
            'recentActivities' => $recentActivities,
        ]);
    }

    private function calculatePercentageChange(float $current, float $previous): float
    {
        if ($previous <= 0.0) {
            return $current > 0.0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    /**
     * @param Collection<int, array<string, mixed>> $bookingActivities
     * @param Collection<int, array<string, mixed>> $customerActivities
     * @return Collection<int, array<string, mixed>>
     */
    private function mergeRecentActivities(Collection $bookingActivities, Collection $customerActivities, int $limit): Collection
    {
        return $bookingActivities
            ->concat($customerActivities)
            ->sortByDesc('timestamp')
            ->take($limit)
            ->values();
    }
}

