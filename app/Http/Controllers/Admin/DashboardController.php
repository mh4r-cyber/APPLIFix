<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ServiceRequest;
use App\Models\Technician;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $counts = ServiceRequest::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => [
                'total' => (int) $counts->sum(),
                'pending' => (int) ($counts['pending'] ?? 0),
                'in_progress' => (int) ($counts['in_progress'] ?? 0),
                'completed' => (int) ($counts['completed'] ?? 0),
            ],
            'attention' => ServiceRequest::with('customer')->where('status', 'pending')->latest('id')->limit(6)->get(),
            'upcoming' => Appointment::with(['request.customer', 'technician'])
                ->upcoming()
                ->where('start_at', '>=', now()->startOfDay())
                ->orderBy('start_at')
                ->limit(4)
                ->get(),
            'workload' => Technician::verified()->withActiveJobs()->orderBy('name')->get(),
        ]);
    }
}
