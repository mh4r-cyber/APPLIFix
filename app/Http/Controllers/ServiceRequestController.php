<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequestRequest;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $requests = $request->user()->serviceRequests()
            ->with('technician')
            ->when(in_array($status, ServiceRequest::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->search((string) $request->query('q'))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('requests.index', ['requests' => $requests]);
    }

    public function create()
    {
        return view('requests.create');
    }

    public function store(StoreServiceRequestRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('attachments');

        // Walk-in customers bring the appliance to us, so no location is stored.
        if (($data['service_method'] ?? null) !== 'home') {
            $data['service_address'] = $data['landmark'] = $data['latitude'] = $data['longitude'] = null;
        }

        $serviceRequest = DB::transaction(function () use ($request, $data) {
            $serviceRequest = $request->user()->serviceRequests()->create($data + ['status' => 'pending']);

            $serviceRequest->updates()->create([
                'status' => 'pending',
                'note' => ServiceRequest::STATUS_NOTES['pending'],
            ]);

            foreach ($request->file('attachments', []) as $file) {
                $serviceRequest->attachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'path' => $file->store("request-attachments/{$serviceRequest->id}"), // private "local" disk
                    'mime_type' => $file->getClientMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }

            return $serviceRequest;
        });

        return redirect()->route('requests.show', $serviceRequest->id)
            ->with('success', "Request {$serviceRequest->number} was submitted. We will confirm your schedule shortly.");
    }

    public function show(Request $request, int $id)
    {
        // Scoped to the signed-in customer: other people's requests return 404.
        $serviceRequest = $request->user()->serviceRequests()
            ->with(['technician', 'updates', 'attachments'])
            ->findOrFail($id);

        return view('requests.show', ['serviceRequest' => $serviceRequest]);
    }

    public function track(Request $request)
    {
        $user = $request->user();

        if ($number = trim((string) $request->query('number'))) {
            $found = null;

            // Accepts "SR-2026-048", "2026-048", "SR-2026-48" or just "48".
            if (preg_match('/^(?:SR-)?(?:(\d{4})-)?(\d+)$/i', $number, $m)) {
                $candidate = $user->serviceRequests()->find((int) $m[2]);
                if ($candidate && ($m[1] === '' || (int) $m[1] === (int) $candidate->created_at->format('Y'))) {
                    $found = $candidate;
                }
            }

            return $found
                ? redirect()->route('requests.show', $found->id)
                : redirect()->route('requests.track')
                    ->withErrors(['number' => 'No request found with that number. It looks like SR-2026-048.'])
                    ->withInput();
        }

        return view('requests.track', [
            'active' => $user->serviceRequests()->open()->with(['technician', 'updates'])->latest('id')->get(),
        ]);
    }
}
