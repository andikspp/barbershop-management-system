<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\CustomerManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerManagementService $customerManagementService
    ) {
    }

    public function index(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', 'all'),
        ];

        return view('customer.index', [
            'customers' => $this->customerManagementService->getPaginatedByBarbershop($barbershopId, $filters),
            'summary' => $this->customerManagementService->getSummaryByBarbershop($barbershopId),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('customer.create');
    }

    public function show(Request $request, Customer $customer): View
    {
        $this->ensureCustomerInCurrentBarbershop($request, $customer);
        $barbershopId = $this->resolveBarbershopId($request);

        $bookings = Booking::query()
            ->forBarbershop($barbershopId)
            ->where('customer_id', $customer->id)
            ->with(['staff:id,name', 'items:id,booking_id,service_name_snapshot'])
            ->orderByDesc('booking_date')
            ->orderByDesc('booking_time')
            ->paginate(10)
            ->withQueryString();

        $historyBaseQuery = Booking::query()
            ->forBarbershop($barbershopId)
            ->where('customer_id', $customer->id);

        $summary = [
            'total_visits' => (clone $historyBaseQuery)->count(),
            'completed_visits' => (clone $historyBaseQuery)->where('status', 'completed')->count(),
            'cancelled_visits' => (clone $historyBaseQuery)->where('status', 'cancelled')->count(),
            'total_spending' => (float) (clone $historyBaseQuery)->where('status', 'completed')->sum('total_amount'),
            'last_visit' => (clone $historyBaseQuery)
                ->where('status', 'completed')
                ->orderByDesc('booking_date')
                ->orderByDesc('booking_time')
                ->first(['booking_date', 'booking_time']),
        ];

        return view('customer.show', [
            'customer' => $customer,
            'bookings' => $bookings,
            'summary' => $summary,
        ]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['barbershop_id'] = $this->resolveBarbershopId($request);

        $this->customerManagementService->create($validated);

        return redirect()
            ->route('customer.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit(Request $request, Customer $customer): View
    {
        $this->ensureCustomerInCurrentBarbershop($request, $customer);

        return view('customer.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $this->ensureCustomerInCurrentBarbershop($request, $customer);

        $validated = $request->validated();
        $validated['barbershop_id'] = $customer->barbershop_id;

        $this->customerManagementService->update($customer, $validated);

        return redirect()
            ->route('customer.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Request $request, Customer $customer): RedirectResponse
    {
        $this->ensureCustomerInCurrentBarbershop($request, $customer);

        $this->customerManagementService->delete($customer);

        return redirect()
            ->route('customer.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }

    private function resolveBarbershopId(Request $request): int
    {
        return (int) ($request->user()->barbershop_id ?? 1);
    }

    private function ensureCustomerInCurrentBarbershop(Request $request, Customer $customer): void
    {
        abort_if(
            $customer->barbershop_id !== $this->resolveBarbershopId($request),
            404
        );
    }
}
