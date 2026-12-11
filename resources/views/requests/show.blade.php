<x-layouts.app title="Request Details">
    @php
        $r = $serviceRequest;
        $tech = $r->technician;
    @endphp

    <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1 rounded text-sm font-medium text-brand hover:underline">
        <x-icon name="chevron-right" class="size-4 rotate-180" /> Back to My Requests
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-muted">{{ $r->number }}</p>
                        <h2 class="mt-0.5 text-2xl font-bold tracking-tight text-navy">{{ $r->appliance_type }}</h2>
                        <p class="text-muted">{{ $r->brand_model }}</p>
                    </div>
                    <x-status-badge :status="$r->status" class="px-3 py-1.5 text-sm" />
                </div>

                <dl class="mt-6 grid gap-x-6 gap-y-4 border-t border-line pt-6 text-sm sm:grid-cols-2">
                    @foreach ([
                        ['Service type', $r->service_type],
                        ['Service method', $r->service_method],
                        ['Preferred date', $r->preferred_date->format('l, M d, Y')],
                        ['Time slot', $r->preferred_time],
                        ['Serial number', $r->serial_number ?: 'Not provided'],
                        ['Submitted', $r->created_at->format('M d, Y, g:i A')],
                    ] as [$label, $value])
                        <div><dt class="text-xs font-medium text-muted">{{ $label }}</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $value }}</dd></div>
                    @endforeach
                    <x-service-location :service-request="$r" />
                    <div class="sm:col-span-2"><dt class="text-xs font-medium text-muted">Problem description</dt><dd class="mt-0.5 leading-relaxed text-slate-700">{{ $r->description }}</dd></div>
                </dl>

                @if (count($r->attachments))
                    <div class="mt-6 border-t border-line pt-6">
                        <h3 class="text-xs font-medium text-muted">Attachments</h3>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            @foreach ($r->attachments as $file)
                                <li>
                                    <a href="{{ route('attachments.show', $file->id) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-line bg-slate-50 px-3 py-1.5 text-sm text-slate-700 hover:border-blue-300 hover:text-brand">
                                        <x-icon name="file" class="size-4 text-muted" /> {{ $file->name }} <span class="text-xs text-muted">{{ $file->size }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-card>

            <x-request-timeline :service-request="$r" customer />
        </div>

        <aside class="space-y-6" aria-label="Technician">
            <x-card>
                <h2 class="font-semibold text-navy">Assigned technician</h2>
                @if ($tech)
                    <div class="mt-4 flex items-center gap-3">
                        <span class="grid size-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-lavender font-semibold text-white" aria-hidden="true">
                            {{ collect(explode(' ', $tech->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-navy">{{ $tech->name }}</p>
                            <p class="truncate text-sm text-muted">{{ $tech->specialization }}</p>
                        </div>
                    </div>
                    @if ($tech->is_verified)
                        <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-800">
                            <x-icon name="badge-check" class="size-4" /> Verified technician
                        </p>
                    @endif
                    <div class="mt-5 grid gap-2">
                        <x-button variant="secondary" href="tel:{{ preg_replace('/\s+/', '', $tech->phone) }}"><x-icon name="phone" class="size-4" /> {{ $tech->phone }}</x-button>
                        <x-button variant="secondary" href="mailto:{{ $tech->email }}"><x-icon name="mail" class="size-4" /> Email technician</x-button>
                    </div>
                @else
                    <x-empty-state icon="wrench" title="Not assigned yet" description="We will assign a technician once your schedule is confirmed." class="py-8" />
                @endif
            </x-card>
            <x-card>
                <h2 class="font-semibold text-navy">Questions about this request?</h2>
                <p class="mt-1 text-sm text-muted">Chat with our customer service team and mention {{ $r->number }}.</p>
                <x-button class="mt-4 w-full" :href="route('support.index', ['ref' => $r->number])"><x-icon name="message-circle" class="size-4" /> Chat with customer service</x-button>
            </x-card>
        </aside>
    </div>
</x-layouts.app>
