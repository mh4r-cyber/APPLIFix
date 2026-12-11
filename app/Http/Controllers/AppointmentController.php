<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $base = fn () => Appointment::with(['request', 'technician'])
            ->whereHas('request', fn ($q) => $q->where('user_id', $request->user()->id));

        return view('appointments.index', [
            'upcoming' => $base()->upcoming()->orderBy('start_at')->get(),
            'past' => $base()->where('status', Appointment::STATUS_COMPLETED)->orderByDesc('start_at')->get(),
        ]);
    }

    public function rate(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'rating_comment' => ['nullable', 'string', 'max:1000', 'required_if:rating,1,2,3', 'min:10'],
        ], [
            'rating_comment.required_if' => 'Please tell us what went wrong so we can improve.',
            'rating_comment.min' => 'Please explain a little more (at least 10 characters).',
        ]);

        $appointment = Appointment::whereHas('request', fn ($q) => $q->where('user_id', $request->user()->id))
            ->findOrFail($id);

        if ($appointment->status !== Appointment::STATUS_COMPLETED) {
            return back()->withErrors(['rating' => 'You can rate a technician after the visit is completed.']);
        }

        if ($appointment->rating !== null) {
            return back()->withErrors(['rating' => 'You have already rated this visit.']);
        }

        $appointment->update([
            'rating' => $data['rating'],
            'rating_comment' => $data['rating'] <= Appointment::LOW_RATING ? trim($data['rating_comment']) : null,
            'rated_at' => now(),
        ]);

        return redirect()->route('appointments.index')->with('success', 'Thanks for rating your technician.');
    }
}
