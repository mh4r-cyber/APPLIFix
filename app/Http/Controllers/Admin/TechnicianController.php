<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TechnicianRequest;
use App\Models\ServiceRequest;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;

class TechnicianController extends Controller
{
    public function index()
    {
        return view('admin.technicians.index', [
            'technicians' => Technician::withActiveJobs()->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.technicians.create');
    }

    public function store(TechnicianRequest $request): RedirectResponse
    {
        Technician::create($request->technicianData());

        return redirect()->route('admin.technicians.index')->with('success', 'Technician added.');
    }

    public function edit(int $id)
    {
        return view('admin.technicians.edit', ['technician' => Technician::findOrFail($id)]);
    }

    public function update(TechnicianRequest $request, int $id): RedirectResponse
    {
        Technician::findOrFail($id)->update($request->technicianData());

        return redirect()->route('admin.technicians.index')->with('success', 'Technician updated.');
    }


    public function destroy(int $id): RedirectResponse
    {
        $technician = Technician::findOrFail($id);

        $active = $technician->serviceRequests()->whereIn('status', ServiceRequest::OPEN_STATUSES)->count();

        if ($active > 0) {
            return redirect()->route('admin.technicians.index')->with(
                'error',
                "{$technician->name} still has {$active} active request".($active === 1 ? '' : 's').'. Reassign '.($active === 1 ? 'it' : 'them').' to another technician first, then delete.'
            );
        }

        // Soft delete: finished jobs keep showing who did the work.
        $technician->delete();

        return redirect()->route('admin.technicians.index')->with('success', "{$technician->name} was deleted.");
    }
}
