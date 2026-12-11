<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $summary = $user->serviceRequests()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $upcoming = Appointment::with(['request', 'technician'])
            ->whereHas('request', fn ($q) => $q->where('user_id', $user->id))
            ->upcoming()
            ->where('start_at', '>=', now()->startOfDay())
            ->orderBy('start_at')
            ->first();

        $declined = $user->serviceRequests()
            ->whereIn('status', ['declined', 'cancelled'])
            ->whereNotNull('decline_reason')
            ->where('updated_at', '>=', now()->subDays(14))
            ->latest('updated_at')
            ->limit(3)
            ->get();

        return view('dashboard', [
            'declined' => $declined,
            'summary' => $summary,
            'recentRequests' => $user->serviceRequests()->with('technician')->latest()->limit(4)->get(),
            'upcoming' => $upcoming,
        ]);
    }
}
