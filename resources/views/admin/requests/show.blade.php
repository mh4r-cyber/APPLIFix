<x-layouts.admin title="Manage Request">
    @php
        $r = $serviceRequest;
        // "Declined" is not listed: declining has its own form that asks for a reason.
        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
        $statusValue = $r->status === 'declined' ? 'cancelled' : $r->status;
    @endphp

    <a href="{{ route('admin.requests.index') }}" class="inline-flex items-center gap-1 rounded text-sm font-medium text-brand hover:underline">
        <x-icon name="chevron-right" class="size-4 rotate-180" /> Back to requests
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><p class="text-sm font-medium text-muted">{{ $r->number }}</p><h2 class="mt-0.5 text-2xl font-bold tracking-tight text-navy">{{ $r->appliance_type }}</h2><p class="text-muted">{{ $r->brand_model }}</p></div>
                    <x-status-badge :status="$r->status" class="px-3 py-1.5 text-sm" />
                </div>
                <dl class="mt-6 grid gap-x-6 gap-y-4 border-t border-line pt-6 text-sm sm:grid-cols-2">
                    @foreach ([['Service type', $r->service_type], ['Service method', $r->service_method], ['Preferred date', $r->preferred_date->format('l, M d, Y')], ['Time slot', $r->preferred_time], ['Serial number', $r->serial_number ?: 'Not provided'], ['Submitted', $r->created_at->format('M d, Y, g:i A')]] as [$l, $v])
                        <div><dt class="text-xs font-medium text-muted">{{ $l }}</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $v }}</dd></div>
                    @endforeach
                    <x-service-location :service-request="$r" />
                    <div class="sm:col-span-2"><dt class="text-xs font-medium text-muted">Problem description</dt><dd class="mt-0.5 leading-relaxed text-slate-700">{{ $r->description }}</dd></div>
                </dl>
                @if (count($r->attachments))
                    <div class="mt-6 border-t border-line pt-6">
                        <h3 class="text-xs font-medium text-muted">Attachments</h3>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            @foreach ($r->attachments as $f)<li><a href="{{ route('attachments.show', $f->id) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-line bg-slate-50 px-3 py-1.5 text-sm text-slate-700 hover:border-blue-300 hover:text-brand"><x-icon name="file" class="size-4 text-muted" /> {{ $f->name }} <span class="text-xs text-muted">{{ $f->size }}</span></a></li>@endforeach
                        </ul>
                    </div>
                @endif
            </x-card>

            @if (in_array($r->status, ['pending', 'confirmed', 'in_progress'], true))
                <x-card>
                    <h2 class="font-semibold text-navy">Next step</h2>
                    <p class="mt-1 text-sm text-muted">
                        @if ($r->status === 'pending') Review the request, then confirm it or decline it with a reason the customer will receive. Once confirmed, it can no longer be declined.
                        @elseif ($r->status === 'confirmed') {{ $r->technician_id ? 'The visit is scheduled. Start work when the technician arrives.' : 'Confirmed. Assign a technician and schedule the visit on the right.' }}
                        @else Work is underway. Mark it completed once the appliance is fixed and tested. @endif
                    </p>
                    <div class="mt-4">@include('admin.requests._actions', ['r' => $r, 'size' => 'md', 'block' => false, 'manage' => false])</div>
                </x-card>
            @endif

            <x-card>
                <h2 class="font-semibold text-navy">Update status</h2>
                <form method="POST" action="{{ route('admin.requests.status', $r->id) }}" class="mt-4 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf @method('PATCH')
                    <x-input as="select" label="New status" name="status" required>
                        @foreach ($statuses as $v => $l)<option value="{{ $v }}" @selected(old('status', $statusValue) === $v)>{{ $l }}</option>@endforeach
                    </x-input>
                    <x-input as="select" label="Technician" name="technician_id" hint="Required for In Progress and Completed. Picking one here assigns them to this request.">
                        <option value="">{{ $r->technician ? 'Keep '.$r->technician->name : 'Select a technician' }}</option>
                        @foreach ($technicians->where('is_verified', true) as $t)
                            <option value="{{ $t->id }}" @selected((string) old('technician_id') === (string) $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </x-input>
                    <x-input as="textarea" label="Note for the customer" name="note" required hint="Shown on the customer's tracking timeline." placeholder="e.g. Technician is replacing the compressor." />
                    <x-button type="submit" ::disabled="submitting"><span x-text="submitting ? 'Saving…' : 'Save status update'">Save status update</span></x-button>
                </form>
            </x-card>

            <x-request-timeline :service-request="$r" />
        </div>

        <aside class="space-y-6" aria-label="Customer and technician">
            <x-card>
                <h2 class="font-semibold text-navy">Customer</h2>
                <p class="mt-3 font-medium text-slate-800">{{ $r->customer->name }}</p>
                <div class="mt-3 grid gap-2">
                    <x-button variant="secondary" href="tel:{{ preg_replace('/\s+/', '', $r->customer->phone) }}"><x-icon name="phone" class="size-4" /> {{ $r->customer->phone }}</x-button>
                    <x-button variant="secondary" href="mailto:{{ $r->customer->email }}"><x-icon name="mail" class="size-4" /> {{ $r->customer->email }}</x-button>
                    <x-button :href="route('admin.support.show', $r->customer->id)"><x-icon name="message-circle" class="size-4" /> Message in chat</x-button>
                </div>
            </x-card>

            <x-card>
                <h2 class="font-semibold text-navy">Assign technician</h2>
                @if ($r->technician)
                    <p class="mt-3 flex items-center gap-2 text-sm text-slate-700"><x-icon name="badge-check" class="size-4 text-success" /> Currently {{ $r->technician->name }}</p>
                @endif
                <form method="POST" action="{{ route('admin.requests.assign', $r->id) }}" class="mt-4 space-y-4">
                    @csrf @method('PATCH')
                    <x-input as="select" label="Technician" name="technician_id" required>
                        <option value="">Select a technician</option>
                        @foreach ($technicians->where('is_verified', true) as $t)
                            <option value="{{ $t->id }}" @selected((string) old('technician_id', $r->technician?->id) === (string) $t->id)>{{ $t->name }} ({{ $t->active_jobs }} active)</option>
                        @endforeach
                    </x-input>
                    <x-input label="Date" name="scheduled_date" type="date" required :value="$r->preferred_date->toDateString()" />
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="Start" name="start_time" type="time" required value="10:00" />
                        <x-input label="End" name="end_time" type="time" required value="12:00" />
                    </div>
                    <x-button type="submit" class="w-full">Assign and schedule</x-button>
                </form>
            </x-card>
        </aside>
    </div>
</x-layouts.admin>
