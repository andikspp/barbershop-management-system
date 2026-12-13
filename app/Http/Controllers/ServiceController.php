<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ServiceManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceManagementService $serviceManagementService
    ) {
    }

    public function index(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', 'all'),
            'sort' => (string) $request->query('sort', ''),
            'direction' => (string) $request->query('direction', 'asc'),
        ];

        return view('services.index', [
            'services' => $this->serviceManagementService->getPaginatedByBarbershop($barbershopId, $filters),
            'summary' => $this->serviceManagementService->getSummaryByBarbershop($barbershopId),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['barbershop_id'] = $this->resolveBarbershopId($request);

        $this->serviceManagementService->create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Request $request, Service $service): View
    {
        $this->ensureServiceInCurrentBarbershop($request, $service);

        return view('services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->ensureServiceInCurrentBarbershop($request, $service);

        $validated = $request->validated();
        $validated['barbershop_id'] = $service->barbershop_id;

        $this->serviceManagementService->update($service, $validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $this->ensureServiceInCurrentBarbershop($request, $service);

        $this->serviceManagementService->delete($service);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    public function toggleActive(Request $request, Service $service): RedirectResponse
    {
        $this->ensureServiceInCurrentBarbershop($request, $service);

        $service = $this->serviceManagementService->toggleActive($service);
        $message = $service->is_active
            ? 'Layanan berhasil diaktifkan.'
            : 'Layanan berhasil dinonaktifkan.';

        return redirect()
            ->route('services.index')
            ->with('success', $message);
    }

    private function resolveBarbershopId(Request $request): int
    {
        return (int) ($request->user()->barbershop_id ?? 1);
    }

    private function ensureServiceInCurrentBarbershop(Request $request, Service $service): void
    {
        abort_if(
            $service->barbershop_id !== $this->resolveBarbershopId($request),
            404
        );
    }
}

