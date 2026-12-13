<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ServiceManagementService
{
    private const SERVICE_CODE_PREFIX = 'SRV-';

    private const SERVICE_CODE_PAD_LENGTH = 4;

    private const SORTABLE_COLUMNS = [
        'service_name',
        'price',
        'duration_minutes',
    ];

    /**
     * @param array{search?:string, status?:string, sort?:string, direction?:string} $filters
     */
    public function getPaginatedByBarbershop(int $barbershopId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');
        $sort = (string) ($filters['sort'] ?? '');
        $direction = strtolower((string) ($filters['direction'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';

        return Service::query()
            ->forBarbershop($barbershopId)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('service_name', 'like', "%{$search}%")
                    ->orWhere('service_code', 'like', "%{$search}%");
            }))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when(
                in_array($sort, self::SORTABLE_COLUMNS, true),
                fn ($query) => $query->orderBy($sort, $direction),
                fn ($query) => $query->latest('id')
            )
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array{total:int, active:int}
     */
    public function getSummaryByBarbershop(int $barbershopId): array
    {
        $baseQuery = Service::query()->forBarbershop($barbershopId);

        $total = (clone $baseQuery)->count();
        $active = (clone $baseQuery)->where('is_active', true)->count();

        return [
            'total' => $total,
            'active' => $active,
        ];
    }

    public function create(array $data): Service
    {
        return DB::transaction(function () use ($data): Service {
            $data['service_code'] = $this->generateServiceCode((int) $data['barbershop_id']);

            return Service::create($data);
        });
    }

    public function update(Service $service, array $data): Service
    {
        $service->update($data);

        return $service->refresh();
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }

    public function toggleActive(Service $service): Service
    {
        $service->update([
            'is_active' => ! $service->is_active,
        ]);

        return $service->refresh();
    }

    private function generateServiceCode(int $barbershopId): string
    {
        $lastNumber = Service::withTrashed()
            ->forBarbershop($barbershopId)
            ->where('service_code', 'like', self::SERVICE_CODE_PREFIX.'%')
            ->lockForUpdate()
            ->pluck('service_code')
            ->map(fn (string $code): int => (int) substr($code, strlen(self::SERVICE_CODE_PREFIX)))
            ->max();

        $nextNumber = ($lastNumber ?? 0) + 1;

        return self::SERVICE_CODE_PREFIX.str_pad((string) $nextNumber, self::SERVICE_CODE_PAD_LENGTH, '0', STR_PAD_LEFT);
    }
}

