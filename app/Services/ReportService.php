<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class ReportService
{
    // ── date-format expressions compatible with PostgreSQL ──────────────
    private function dateFmt(string $groupBy, string $column = 'booking_date'): string
    {
        return match ($groupBy) {
            'week'  => "TO_CHAR($column, 'IYYY-\"W\"IW')",
            'month' => "TO_CHAR($column, 'YYYY-MM')",
            default => "TO_CHAR($column, 'YYYY-MM-DD')",
        };
    }

    /**
     * Filter status dan kapster untuk query yang memuat tabel bookings.
     *
     * @param \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder $query
     * @param array{status?:?string, staff_id?:int|string|null} $filters
     */
    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->where('bookings.status', $filters['status']);
        }

        if (! empty($filters['staff_id'])) {
            $query->where('bookings.staff_id', (int) $filters['staff_id']);
        }
    }

    public function getKpiStats(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        $base = fn() => Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters));

        $totalBookings     = $base()->count();
        $completedBookings = $base()->where('status', 'completed')->count();
        $cancelledBookings = $base()->where('status', 'cancelled')->count();
        $revenue           = (float) $base()->revenue()->sum('total_amount');
        $discount          = (float) $base()->revenue()->sum('discount_amount');
        $paidBookings      = $base()->revenue()->count();
        $uniqueCustomers   = $base()->whereNotNull('customer_id')->distinct('customer_id')->count('customer_id');

        return [
            'total_revenue'      => $revenue,
            'total_discount'     => $discount,
            'total_bookings'     => $totalBookings,
            'completed_bookings' => $completedBookings,
            'cancelled_bookings' => $cancelledBookings,
            'unique_customers'   => $uniqueCustomers,
            'avg_order_value'    => $paidBookings > 0 ? round($revenue / $paidBookings, 2) : 0,
            'completion_rate'    => $totalBookings > 0 ? round(($completedBookings / $totalBookings) * 100, 1) : 0,
            'cancellation_rate'  => $totalBookings > 0 ? round(($cancelledBookings / $totalBookings) * 100, 1) : 0,
        ];
    }

    public function getRevenueTrend(int $barbershopId, string $dateFrom, string $dateTo, string $groupBy = 'day', array $filters = []): array
    {
        $fmt = $this->dateFmt($groupBy);

        $rows = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->select(
                DB::raw("$fmt as period"),
                // Single quotes for string literals — required in PostgreSQL
                DB::raw('SUM(CASE WHEN '.Booking::REVENUE_CONDITION.' THEN total_amount ELSE 0 END) as revenue'),
                DB::raw('COUNT(*) as bookings'),
                DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            )
            // PostgreSQL does NOT allow aliasing in GROUP BY — repeat the full expression
            ->groupByRaw($fmt)
            ->orderByRaw($fmt)
            ->get();

        return [
            'labels'    => $rows->pluck('period')->toArray(),
            'revenue'   => $rows->pluck('revenue')->map(fn($v) => (float) $v)->toArray(),
            'bookings'  => $rows->pluck('bookings')->map(fn($v) => (int) $v)->toArray(),
            'completed' => $rows->pluck('completed')->map(fn($v) => (int) $v)->toArray(),
        ];
    }

    public function getBookingStatusDistribution(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        $rows = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $labels = ['pending' => 'Pending', 'confirmed' => 'Dikonfirmasi', 'in_progress' => 'Berlangsung', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
        $colors = ['pending' => '#F59E0B', 'confirmed' => '#3B82F6', 'in_progress' => '#8B5CF6', 'completed' => '#10B981', 'cancelled' => '#EF4444'];

        return [
            'labels' => $rows->map(fn($r) => $labels[$r->status] ?? ucfirst($r->status))->toArray(),
            'values' => $rows->pluck('total')->map(fn($v) => (int) $v)->toArray(),
            'colors' => $rows->map(fn($r) => $colors[$r->status] ?? '#6B7280')->toArray(),
        ];
    }

    public function getTopServices(int $barbershopId, string $dateFrom, string $dateTo, int $limit = 10, array $filters = []): array
    {
        $rows = BookingItem::query()
            ->select(
                'booking_items.service_name_snapshot',
                DB::raw('SUM(booking_items.qty) as total_qty'),
                DB::raw('SUM(CASE WHEN '.Booking::REVENUE_CONDITION.' THEN booking_items.line_total ELSE 0 END) as total_revenue'),
                DB::raw('COUNT(DISTINCT booking_items.booking_id) as booking_count')
            )
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('bookings.barbershop_id', $barbershopId)
            ->whereNull('bookings.deleted_at')
            ->whereBetween('bookings.booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->whereIn('bookings.status', ['completed', 'in_progress'])
            ->groupBy('booking_items.service_name_snapshot')
            ->orderByDesc('total_qty')
            ->limit($limit)
            ->get();

        return [
            'labels'  => $rows->pluck('service_name_snapshot')->toArray(),
            'qty'     => $rows->pluck('total_qty')->map(fn($v) => (int) $v)->toArray(),
            'revenue' => $rows->pluck('total_revenue')->map(fn($v) => (float) $v)->toArray(),
        ];
    }

    public function getStaffPerformance(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        $rows = DB::table('bookings')
            ->join('staffs', 'staffs.id', '=', 'bookings.staff_id')
            ->where('bookings.barbershop_id', $barbershopId)
            ->whereNull('bookings.deleted_at')
            ->whereNotNull('bookings.staff_id')
            ->whereBetween('bookings.booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->select(
                'staffs.id',
                'staffs.name as staff_name',
                DB::raw('COUNT(*) as total_bookings'),
                // Single quotes required — PostgreSQL treats "completed" as identifier
                DB::raw("SUM(CASE WHEN bookings.status = 'completed' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN bookings.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled"),
                DB::raw('SUM(CASE WHEN '.Booking::REVENUE_CONDITION.' THEN 1 ELSE 0 END) as paid'),
                DB::raw('SUM(CASE WHEN '.Booking::REVENUE_CONDITION.' THEN bookings.total_amount ELSE 0 END) as revenue')
            )
            ->groupBy('staffs.id', 'staffs.name')
            ->orderByDesc('total_bookings')
            ->get();

        return $rows->map(fn($r) => [
            'name'            => $r->staff_name,
            'total_bookings'  => (int) $r->total_bookings,
            'completed'       => (int) $r->completed,
            'cancelled'       => (int) $r->cancelled,
            'revenue'         => (float) $r->revenue,
            'avg_revenue'     => $r->paid > 0 ? round((float) $r->revenue / $r->paid, 2) : 0,
            'completion_rate' => $r->total_bookings > 0 ? round(($r->completed / $r->total_bookings) * 100, 1) : 0,
        ])->toArray();
    }

    public function getCustomerGrowth(int $barbershopId, string $dateFrom, string $dateTo, string $groupBy = 'day'): array
    {
        // Use PostgreSQL cast syntax: created_at::date (DATE() function does not exist in pgsql)
        $fmt = $this->dateFmt($groupBy, 'created_at::date');

        $rows = Customer::query()
            ->forBarbershop($barbershopId)
            ->whereBetween(DB::raw('created_at::date'), [$dateFrom, $dateTo])
            ->select(DB::raw("$fmt as period"), DB::raw('COUNT(*) as new_customers'))
            ->groupByRaw($fmt)
            ->orderByRaw($fmt)
            ->get();

        return [
            'labels' => $rows->pluck('period')->toArray(),
            'values' => $rows->pluck('new_customers')->map(fn($v) => (int) $v)->toArray(),
        ];
    }

    public function getPaymentMethodDistribution(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        $rows = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->revenue()
            ->whereNotNull('payment_method')
            ->select('payment_method', DB::raw('COUNT(*) as total'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('payment_method')
            ->get();

        $methodLabels = ['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit'];

        return [
            'labels'  => $rows->map(fn($r) => $methodLabels[$r->payment_method] ?? ucfirst($r->payment_method))->toArray(),
            'counts'  => $rows->pluck('total')->map(fn($v) => (int) $v)->toArray(),
            'revenue' => $rows->pluck('revenue')->map(fn($v) => (float) $v)->toArray(),
        ];
    }

    public function getHourlyDistribution(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        // HOUR() is MySQL-only; PostgreSQL uses EXTRACT(HOUR FROM ...) which returns numeric → cast to int
        $hourExpr = 'EXTRACT(HOUR FROM booking_time)::int';

        $rows = Booking::query()
            ->forBarbershop($barbershopId)
            ->whereBetween('booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->select(DB::raw("$hourExpr as hour"), DB::raw('COUNT(*) as total'))
            ->groupByRaw($hourExpr)
            ->orderByRaw($hourExpr)
            ->pluck('total', 'hour');

        $labels = [];
        $values = [];
        for ($h = 7; $h <= 21; $h++) {
            $labels[] = sprintf('%02d:00', $h);
            $values[] = (int) ($rows[$h] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function getRevenueByService(int $barbershopId, string $dateFrom, string $dateTo, array $filters = []): array
    {
        $rows = BookingItem::query()
            ->select('booking_items.service_name_snapshot', DB::raw('SUM(booking_items.line_total) as revenue'))
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('bookings.barbershop_id', $barbershopId)
            ->whereNull('bookings.deleted_at')
            ->whereBetween('bookings.booking_date', [$dateFrom, $dateTo])
            ->tap(fn ($query) => $this->applyFilters($query, $filters))
            ->whereRaw('('.Booking::REVENUE_CONDITION.')')
            ->groupBy('booking_items.service_name_snapshot')
            ->orderByDesc('revenue')
            ->limit(8)
            ->get();

        return [
            'labels' => $rows->pluck('service_name_snapshot')->toArray(),
            'values' => $rows->pluck('revenue')->map(fn($v) => (float) $v)->toArray(),
        ];
    }

    /** @return array<int, array<int, mixed>> */
    public function getExportData(int $barbershopId, array $filters): array
    {
        $query = Booking::query()
            ->forBarbershop($barbershopId)
            ->with(['customer:id,name,phone', 'staff:id,name', 'items:id,booking_id,service_name_snapshot,qty,price,line_total'])
            ->whereBetween('booking_date', [$filters['date_from'], $filters['date_to']]);

        $this->applyFilters($query, $filters);

        return $query->orderBy('booking_date')->orderBy('booking_time')->get()
            ->map(function (Booking $b): array {
                $services = $b->items->map(fn($i) => $i->service_name_snapshot . ' (x' . $i->qty . ')')->implode(', ');
                return [
                    $b->booking_code,
                    $b->booking_date?->format('d/m/Y') ?? '',
                    substr((string) $b->booking_time, 0, 5),
                    $b->customer_name ?: ($b->customer?->name ?? '-'),
                    $b->customer?->phone ?? '-',
                    $b->staff?->name ?? '-',
                    $services,
                    $b->status,
                    $b->payment_status ?? '-',
                    $b->payment_method ?? '-',
                    (float) $b->subtotal,
                    (float) $b->discount_amount,
                    (float) $b->total_amount,
                ];
            })->toArray();
    }
}
