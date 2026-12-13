<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\Staff;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function __construct(
        protected StaffService $staffService
    ) {
    }

    public function index(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', 'all'),
        ];

        return view('kapster.index', [
            'staffs' => $this->staffService->getPaginatedByBarbershop($barbershopId, $filters),
            'summary' => $this->staffService->getSummaryByBarbershop($barbershopId),
            'filters' => $filters,
        ]);
    }

    public function schedule(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', 'all'),
            'day' => $request->query('day', ''),
        ];

        return view('kapster.schedule', [
            'scheduleOverview' => $this->staffService->getScheduleOverviewByBarbershop($barbershopId, $filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('kapster.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $staffData = Arr::only($validated, ['name', 'phone', 'is_active']);
        $staffData['barbershop_id'] = $this->resolveBarbershopId($request);

        $this->staffService->createWithSchedules($staffData, $validated['schedules'] ?? []);

        return redirect()
            ->route('kapster.index')
            ->with('success', 'Data staff berhasil ditambahkan.');
    }

    public function edit(Request $request, Staff $staff): View
    {
        $this->ensureStaffInCurrentBarbershop($request, $staff);
        $staff->loadMissing('schedules');

        return view('kapster.edit', compact('staff'));
    }

    public function update(UpdateStaffRequest $request, Staff $staff): RedirectResponse
    {
        $this->ensureStaffInCurrentBarbershop($request, $staff);

        $validated = $request->validated();
        $staffData = Arr::only($validated, ['name', 'phone', 'is_active']);
        $staffData['barbershop_id'] = $staff->barbershop_id;

        $this->staffService->updateWithSchedules($staff, $staffData, $validated['schedules'] ?? []);

        return redirect()
            ->route('kapster.index')
            ->with('success', 'Data staff berhasil diperbarui.');
    }

    public function destroy(Request $request, Staff $staff): RedirectResponse
    {
        $this->ensureStaffInCurrentBarbershop($request, $staff);

        $this->staffService->delete($staff);

        return redirect()
            ->route('kapster.index')
            ->with('success', 'Data staff berhasil dihapus.');
    }

    public function toggleActive(Request $request, Staff $staff): RedirectResponse
    {
        $this->ensureStaffInCurrentBarbershop($request, $staff);

        $staff = $this->staffService->toggleActive($staff);
        $message = $staff->is_active
            ? 'Staff berhasil diaktifkan.'
            : 'Staff berhasil dinonaktifkan.';

        return redirect()
            ->route('kapster.index')
            ->with('success', $message);
    }

    private function resolveBarbershopId(Request $request): int
    {
        return (int) ($request->user()->barbershop_id ?? 1);
    }

    private function ensureStaffInCurrentBarbershop(Request $request, Staff $staff): void
    {
        abort_if(
            $staff->barbershop_id !== $this->resolveBarbershopId($request),
            404
        );
    }
}
