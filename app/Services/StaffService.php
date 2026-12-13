<?php

namespace App\Services;

use App\Models\Staff;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class StaffService
{
    private const DAY_NAMES = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * @param array{search?:string, status?:string} $filters
     */
    public function getPaginatedByBarbershop(int $barbershopId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');

        return Staff::query()
            ->forBarbershop($barbershopId)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array{total:int, active:int, inactive:int}
     */
    public function getSummaryByBarbershop(int $barbershopId): array
    {
        $baseQuery = Staff::query()->forBarbershop($barbershopId);

        $total = (clone $baseQuery)->count();
        $active = (clone $baseQuery)->where('is_active', true)->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $total - $active,
        ];
    }

    public function createWithSchedules(array $staffData, array $schedules): Staff
    {
        return DB::transaction(function () use ($staffData, $schedules): Staff {
            $staff = Staff::create($staffData);
            $this->syncSchedules($staff, $schedules);

            return $staff->refresh()->load('schedules');
        });
    }

    public function updateWithSchedules(Staff $staff, array $staffData, array $schedules): Staff
    {
        return DB::transaction(function () use ($staff, $staffData, $schedules): Staff {
            $staff->update($staffData);
            $this->syncSchedules($staff, $schedules);

            return $staff->refresh()->load('schedules');
        });
    }

    public function delete(Staff $staff): void
    {
        $staff->delete();
    }

    public function toggleActive(Staff $staff): Staff
    {
        $staff->update([
            'is_active' => ! $staff->is_active,
        ]);

        return $staff->refresh();
    }

    /**
     * @param array{search?:string, status?:string, day?:int|string|null} $filters
     * @return array{
     *     days: array<int, array{name:string, working:int, off:int}>,
     *     staffs: array<int, array{
     *         id:int,
     *         name:string,
     *         is_active:bool,
     *         days: array<int, array{is_working:bool, time_range:?string}>
     *     }>
     * }
     */
    public function getScheduleOverviewByBarbershop(int $barbershopId, array $filters = []): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');
        $day = $filters['day'] ?? null;
        $day = ($day === null || $day === '') ? null : (int) $day;

        $staffs = Staff::query()
            ->forBarbershop($barbershopId)
            ->select(['id', 'name', 'is_active'])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($day !== null, fn ($query) => $query->whereHas(
                'schedules',
                fn ($scheduleQuery) => $scheduleQuery->where('day_of_week', $day)->where('is_working', true)
            ))
            ->with(['schedules' => fn ($query) => $query->select([
                'id',
                'staff_id',
                'day_of_week',
                'is_working',
                'start_time',
                'end_time',
            ])])
            ->orderBy('name')
            ->get();

        $days = collect(self::DAY_NAMES)->mapWithKeys(fn ($name, $day) => [
            $day => ['name' => $name, 'working' => 0, 'off' => 0],
        ])->all();

        $staffRows = $staffs->map(function (Staff $staff) use (&$days): array {
            $scheduleByDay = $staff->schedules->keyBy('day_of_week');
            $rowDays = [];

            for ($day = 0; $day <= 6; $day++) {
                $schedule = $scheduleByDay->get($day);
                $isWorking = (bool) ($schedule?->is_working ?? false);
                $timeRange = null;

                if ($isWorking && filled($schedule?->start_time) && filled($schedule?->end_time)) {
                    $timeRange = substr((string) $schedule->start_time, 0, 5)
                        .' - '
                        .substr((string) $schedule->end_time, 0, 5);
                }

                if ($isWorking) {
                    $days[$day]['working']++;
                } else {
                    $days[$day]['off']++;
                }

                $rowDays[$day] = [
                    'is_working' => $isWorking,
                    'time_range' => $timeRange,
                ];
            }

            return [
                'id' => $staff->id,
                'name' => $staff->name,
                'is_active' => (bool) $staff->is_active,
                'days' => $rowDays,
            ];
        })->all();

        return [
            'days' => $days,
            'staffs' => $staffRows,
        ];
    }

    private function syncSchedules(Staff $staff, array $schedules): void
    {
        $dayOfWeeks = [];

        foreach ($schedules as $schedule) {
            $day = (int) $schedule['day_of_week'];
            $isWorking = (bool) ($schedule['is_working'] ?? false);

            $staff->schedules()->updateOrCreate(
                ['day_of_week' => $day],
                [
                    'is_working' => $isWorking,
                    'start_time' => $isWorking ? ($schedule['start_time'] ?? null) : null,
                    'end_time' => $isWorking ? ($schedule['end_time'] ?? null) : null,
                ]
            );

            $dayOfWeeks[] = $day;
        }

        $staff->schedules()
            ->when($dayOfWeeks !== [], fn ($query) => $query->whereNotIn('day_of_week', $dayOfWeeks))
            ->when($dayOfWeeks === [], fn ($query) => $query)
            ->delete();
    }
}
