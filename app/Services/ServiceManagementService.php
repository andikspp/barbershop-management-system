<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceManagementService
{
    public function getPaginatedByBarbershop(int $barbershopId, int $perPage = 10): LengthAwarePaginator
    {
        return Service::query()
            ->forBarbershop($barbershopId)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array{total:int, active:int, average_price:float}
     */
    public function getSummaryByBarbershop(int $barbershopId): array
    {
        $baseQuery = Service::query()->forBarbershop($barbershopId);

        $total = (clone $baseQuery)->count();
        $active = (clone $baseQuery)->where('is_active', true)->count();
        $averagePrice = (float) ((clone $baseQuery)->avg('price') ?? 0);

        return [
            'total' => $total,
            'active' => $active,
            'average_price' => $averagePrice,
        ];
    }

    public function create(array $data): Service
    {
        return Service::create($data);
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
}

