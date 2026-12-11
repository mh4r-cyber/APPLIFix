@props(['serviceRequest'])
@php $r = $serviceRequest; @endphp
@if ($r->isHomeService())
    <div class="sm:col-span-2">
        <dt class="text-xs font-medium text-muted">Service location (home visit)</dt>
        <dd class="mt-0.5 font-medium text-slate-800">
            @if ($r->service_address)
                <span class="flex items-start gap-1.5"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand" /> <span>{{ $r->service_address }}</span></span>
                @if ($r->landmark)<span class="mt-0.5 block pl-5.5 text-sm font-normal text-muted">Landmark: {{ $r->landmark }}</span>@endif
            @else
                <span class="font-normal text-muted">No address was given.</span>
            @endif
            @if ($r->map_url)
                <a href="{{ $r->map_url }}" target="_blank" rel="noopener noreferrer" class="mt-1.5 inline-flex items-center gap-1 rounded text-sm font-semibold text-brand hover:underline">
                    <x-icon name="external-link" class="size-4" /> {{ $r->latitude !== null ? 'Open pinned location in Maps' : 'Find address in Maps' }}
                </a>
            @endif
        </dd>
    </div>
@else
    <div class="sm:col-span-2">
        <dt class="text-xs font-medium text-muted">Service location</dt>
        <dd class="mt-0.5 font-medium text-slate-800">Walk-in at {{ config('shop.name') }}, {{ config('shop.address') }}</dd>
    </div>
@endif
