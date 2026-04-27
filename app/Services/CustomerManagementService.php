<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerManagementService
{
    public function getPaginatedByBarbershop(int $barbershopId, int $perPage = 10): LengthAwarePaginator
    {
        return Customer::query()
            ->forBarbershop($barbershopId)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array{total:int, active:int, new_this_month:int}
     */
    public function getSummaryByBarbershop(int $barbershopId): array
    {
        $baseQuery = Customer::query()->forBarbershop($barbershopId);

        $total = (clone $baseQuery)->count();
        $active = (clone $baseQuery)->where('is_active', true)->count();
        $newThisMonth = (clone $baseQuery)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'new_this_month' => $newThisMonth,
        ];
    }

    public function create(array $data): Customer
    {
        return Customer::create($data);
    }

    public function update(Customer $customer, array $data): Customer
    {
        $customer->update($data);

        return $customer->refresh();
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }
}
