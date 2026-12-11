<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('admin.appointments.index', [
            'appointments' => Appointment::with(['request.customer', 'technician'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderByDesc('start_at')
                ->get(),
        ]);
    }
}
