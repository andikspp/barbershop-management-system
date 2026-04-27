<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function index(Request $request): View
    {
        $barbershopId = (int) ($request->user()->barbershop_id ?? 1);

        $queues = Booking::query()
            ->forBarbershop($barbershopId)
            ->with(['customer:id,name', 'staff:id,name'])
            ->whereDate('booking_date', today())
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('booking_time')
            ->get();

        return view('queue.index', [
            'queues' => $queues,
            'summary' => [
                'total' => $queues->count(),
                'pending' => $queues->where('status', 'pending')->count(),
                'in_progress' => $queues->where('status', 'in_progress')->count(),
            ],
        ]);
    }
}
