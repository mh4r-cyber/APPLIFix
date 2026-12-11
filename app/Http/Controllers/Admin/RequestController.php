<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\ServiceRequest;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $technician = $request->query('technician');

        $requests = ServiceRequest::with(['customer', 'technician'])
            ->when(in_array($status, ServiceRequest::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($technician === 'none', fn ($q) => $q->whereNull('technician_id'))
            ->when(ctype_digit((string) $technician), fn ($q) => $q->where('technician_id', (int) $technician))
            ->search((string) $request->query('q'), true)
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.requests.index', [
            'requests' => $requests,
            'technicians' => Technician::withActiveJobs()->orderBy('name')->get(),
        ]);
    }

    public function show(int $id)
    {
        return view('admin.requests.show', [
            'serviceRequest' => ServiceRequest::with(['customer', 'technician', 'updates', 'attachments', 'appointment'])->findOrFail($id),
            'technicians' => Technician::withActiveJobs()->orderBy('name')->get(),
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_values(array_diff(ServiceRequest::STATUSES, ['declined'])))],
            'note' => ['required', 'string', 'min:5', 'max:1000'],
            'technician_id' => ['nullable', 'integer', Rule::exists('technicians', 'id')->where('is_verified', true)->whereNull('deleted_at')],
        ], [
            'technician_id.exists' => 'Choose a verified technician.',
        ]);

        $serviceRequest = ServiceRequest::with('appointment')->findOrFail($id);
        $technicianId = $data['technician_id'] ?? $serviceRequest->technician_id;

        if (in_array($data['status'], ['in_progress', 'completed'], true) && ! $technicianId) {
            throw ValidationException::withMessages([
                'technician_id' => 'Select a technician before marking this request as in progress or completed.',
            ]);
        }

        DB::transaction(function () use ($serviceRequest, $data, $technicianId) {
            $serviceRequest->update([
                'technician_id' => $technicianId,
                'status' => $data['status'],
                // A cancellation note doubles as the reason the customer sees.
                'decline_reason' => $data['status'] === 'cancelled' ? $data['note'] : null,
            ]);
            $serviceRequest->updates()->create(['status' => $data['status'], 'note' => $data['note']]);

            // Keep the appointment in step with the request.
            if ($appointment = $serviceRequest->appointment) {
                if ($technicianId && $appointment->technician_id !== (int) $technicianId) {
                    $appointment->update(['technician_id' => $technicianId]);
                }
                $mapped = match ($data['status']) {
                    'confirmed' => $appointment->status === Appointment::STATUS_SCHEDULED ? Appointment::STATUS_CONFIRMED : null,
                    'completed' => Appointment::STATUS_COMPLETED,
                    'cancelled' => Appointment::STATUS_CANCELLED,
                    default => null,
                };
                if ($mapped) {
                    $appointment->update(['status' => $mapped]);
                }
            }
        });

        return back()->with('success', 'Status updated and the customer timeline now has your note.');
    }

    /** One-click "Confirm" for a pending request. */
    public function confirm(int $id): RedirectResponse
    {
        $serviceRequest = ServiceRequest::with('appointment')->findOrFail($id);

        if ($serviceRequest->status !== 'pending') {
            return back()->with('error', "{$serviceRequest->number} is not pending, so it cannot be confirmed.");
        }

        DB::transaction(function () use ($serviceRequest) {
            $serviceRequest->update(['status' => 'confirmed', 'decline_reason' => null]);
            $serviceRequest->updates()->create([
                'status' => 'confirmed',
                'note' => $serviceRequest->technician_id
                    ? ServiceRequest::STATUS_NOTES['confirmed']
                    : 'Your request has been confirmed. A technician will be assigned shortly.',
            ]);

            if ($serviceRequest->appointment && $serviceRequest->appointment->status === Appointment::STATUS_SCHEDULED) {
                $serviceRequest->appointment->update(['status' => Appointment::STATUS_CONFIRMED]);
            }
        });

        return back()->with('success', $serviceRequest->technician_id
            ? "{$serviceRequest->number} confirmed. The customer can see it on their tracking page."
            : "{$serviceRequest->number} confirmed. Open the request to assign a technician and schedule the visit.");
    }

    /** Decline a request and tell the customer why (timeline + support chat). */
    public function decline(Request $request, int $id): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reason.required' => 'Write a reason so the customer knows why the request was declined.',
            'reason.min' => 'The reason is too short. Give the customer a clear explanation.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $reason = trim($validator->validated()['reason']);
        $serviceRequest = ServiceRequest::with(['appointment', 'customer'])->findOrFail($id);

        if ($serviceRequest->status !== 'pending') {
            return back()->with('error', "{$serviceRequest->number} is already {$serviceRequest->status}, so it can no longer be declined. Use the status form on the request page to cancel it.");
        }

        DB::transaction(function () use ($request, $serviceRequest, $reason) {
            $serviceRequest->update(['status' => 'declined', 'decline_reason' => $reason]);
            $serviceRequest->updates()->create(['status' => 'declined', 'note' => 'Declined: '.$reason]);

            if ($serviceRequest->appointment) {
                $serviceRequest->appointment->update(['status' => Appointment::STATUS_CANCELLED]);
            }

            // Also drop it in the customer's support chat so they are notified.
            ChatMessage::create([
                'customer_id' => $serviceRequest->user_id,
                'sender_id' => $request->user()->id,
                'body' => "Hi {$serviceRequest->customer->name}, we could not accept your request {$serviceRequest->number} ({$serviceRequest->appliance_type}). Reason: {$reason}",
            ]);
        });

        return back()->with('success', "{$serviceRequest->number} declined. The customer can see your reason on their request and in chat.");
    }

    public function assign(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'technician_id' => ['required', 'integer', Rule::exists('technicians', 'id')->where('is_verified', true)->whereNull('deleted_at')],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'technician_id.exists' => 'Choose a verified technician.',
        ]);

        $serviceRequest = ServiceRequest::with('appointment')->findOrFail($id);

        if (in_array($serviceRequest->status, ['completed', 'cancelled', 'declined'], true)) {
            throw ValidationException::withMessages([
                'technician_id' => 'This request is already closed and cannot be rescheduled.',
            ]);
        }

        $start = Carbon::parse("{$data['scheduled_date']} {$data['start_time']}");
        $end = Carbon::parse("{$data['scheduled_date']} {$data['end_time']}");

        $clash = Appointment::where('technician_id', $data['technician_id'])
            ->upcoming()
            ->where('service_request_id', '!=', $serviceRequest->id)
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($clash) {
            throw ValidationException::withMessages([
                'start_time' => 'That technician already has an appointment during this time.',
            ]);
        }

        DB::transaction(function () use ($serviceRequest, $data, $start, $end) {
            $serviceRequest->technician_id = $data['technician_id'];

            if ($serviceRequest->status === 'pending') {
                $serviceRequest->status = 'confirmed';
                $serviceRequest->updates()->create([
                    'status' => 'confirmed',
                    'note' => ServiceRequest::STATUS_NOTES['confirmed'],
                ]);
            }
            $serviceRequest->save();

            Appointment::updateOrCreate(
                ['service_request_id' => $serviceRequest->id],
                [
                    'technician_id' => $data['technician_id'],
                    'start_at' => $start,
                    'end_at' => $end,
                    'status' => in_array($serviceRequest->status, ['confirmed', 'in_progress'], true)
                        ? Appointment::STATUS_CONFIRMED
                        : Appointment::STATUS_SCHEDULED,
                ]
            );
        });

        return redirect()->route('admin.requests.show', $id)
            ->with('success', 'Technician assigned and appointment scheduled.');
    }
}
