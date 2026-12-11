@php
    $size = $size ?? 'sm';
    $block = $block ?? false;
    $quickReasons = [
        'The technician is not available on the requested date.',
        'We do not service your area yet.',
        'We cannot repair this type of appliance.',
        'The request details are incomplete or unclear. Please book again with more information.',
    ];
@endphp
<div x-data="{ open: false, reason: '' }" class="{{ $block ? 'flex-1' : 'inline-flex' }}">
    <x-button type="button" :size="$size" variant="danger" class="{{ $block ? 'w-full' : '' }}" @click="open = true">
        <x-icon name="x" class="size-4" /> Decline
    </x-button>

    <template x-teleport="body">
        <div x-cloak x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true"
             aria-labelledby="decline-title-{{ $r->id }}" @keydown.escape.window="open = false">
            <div class="absolute inset-0 bg-navy/60" @click="open = false"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" x-trap.noscroll="open">
                <h3 id="decline-title-{{ $r->id }}" class="text-lg font-bold text-navy">Decline {{ $r->number }}</h3>
                <p class="mt-1 text-sm text-muted">{{ $r->appliance_type }} for {{ $r->customer->name ?? 'the customer' }}. The customer will see your reason on their request page and in their support chat.</p>

                <form method="POST" action="{{ route('admin.requests.decline', $r->id) }}" class="mt-4 space-y-3">
                    @csrf @method('PATCH')
                    <div>
                        <label for="decline-reason-{{ $r->id }}" class="mb-1.5 block text-sm font-medium text-navy">Reason for the customer <span class="text-red-600" aria-hidden="true">*</span></label>
                        <textarea id="decline-reason-{{ $r->id }}" name="reason" rows="4" required minlength="5" maxlength="1000" x-model="reason"
                                  placeholder="Explain clearly why this request cannot be accepted."
                                  class="block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-brand"></textarea>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-muted">Quick reasons</p>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            @foreach ($quickReasons as $text)
                                <button type="button" @click="reason = @js($text)" class="rounded-full border border-line bg-slate-50 px-2.5 py-1 text-left text-xs text-slate-700 hover:border-brand hover:text-brand">{{ \Illuminate\Support\Str::limit($text, 42) }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
                        <x-button type="button" variant="secondary" @click="open = false">Keep request</x-button>
                        <x-button type="submit" variant="danger" ::disabled="reason.trim().length < 5">Decline and notify customer</x-button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
