<x-layouts.app title="Appointments">
    @php $blocks = ['from-navy to-brand', 'from-brand to-cyan', 'from-lavender to-brand']; @endphp

    <h2 class="text-2xl font-bold tracking-tight text-navy">Appointments</h2>
    <p class="mt-1 text-muted">Your scheduled visits and past service history.</p>

    <section class="mt-8" aria-labelledby="upcoming-title">
        <h3 id="upcoming-title" class="font-semibold text-navy">Upcoming</h3>
        <ul class="mt-3 space-y-3">
            @forelse ($upcoming as $a)
                <li>
                    <x-card class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-gradient-to-br {{ $blocks[$loop->index % 3] }} text-center text-white">
                            <div><p class="text-xs font-medium">{{ $a->start->format('M') }}</p><p class="text-2xl font-bold leading-none">{{ $a->start->format('d') }}</p></div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-navy">{{ $a->request->appliance_type }} <span class="font-normal text-muted">&middot; {{ $a->request->brand_model }}</span></p>
                            <p class="text-sm text-muted">{{ $a->request->service_type }}</p>
                            <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-700">
                                <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4 text-muted" /> {{ $a->start->format('D, g:i A') }} &ndash; {{ $a->end->format('g:i A') }}</span>
                                <span class="inline-flex items-center gap-1.5"><x-icon name="wrench" class="size-4 text-muted" /> {{ $a->technician->name }}</span>
                            </p>
                        </div>
                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                            <x-status-badge :status="$a->status" />
                            <x-button variant="secondary" :href="route('requests.show', $a->request->id)" class="px-4 py-2">Details</x-button>
                        </div>
                    </x-card>
                </li>
            @empty
                <li><x-card><x-empty-state icon="calendar" title="No upcoming appointments" description="Book a repair and your confirmed visit will show up here.">
                    <x-button :href="route('requests.create')">New Request</x-button></x-empty-state></x-card></li>
            @endforelse
        </ul>
    </section>

    <section class="mt-10" aria-labelledby="past-title">
        <h3 id="past-title" class="font-semibold text-navy">Past</h3>
        <ul class="mt-3 space-y-3">
            @forelse ($past as $a)
                <li>
                    <x-card>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-navy">{{ $a->request->appliance_type }} <span class="font-normal text-muted">&middot; {{ $a->request->service_type }}</span></p>
                                <p class="mt-0.5 text-sm text-muted">{{ $a->technician->name }} &middot; {{ $a->start->format('M d, Y') }}</p>
                            </div>
                            <x-status-badge :status="$a->status" />
                        </div>

                        @if ($a->rating)
                            <p class="mt-3 flex items-center gap-1" role="img" aria-label="Rated {{ $a->rating }} out of 5 stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <x-icon name="star" class="size-5 {{ $i <= $a->rating ? 'fill-yellow-400 text-yellow-500' : 'text-slate-300' }}" />
                                @endfor
                            </p>
                            @if ($a->rating_comment)<p class="mt-2 text-sm text-slate-600">Your feedback: {{ $a->rating_comment }}</p>@endif
                        @else
                            <form method="POST" action="{{ route('appointments.rate', $a->id) }}" class="mt-4 border-t border-line pt-4" x-data="{ value: {{ (int) old('rating', 0) }}, hover: 0, low: {{ \App\Models\Appointment::LOW_RATING }} }">
                                @csrf
                                <fieldset>
                                    <legend class="text-sm font-medium text-navy">How was the service?</legend>
                                    <div class="mt-2 flex items-center gap-1" @mouseleave="hover = 0">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="cursor-pointer" @mouseenter="hover = {{ $i }}">
                                                <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" x-model.number="value">
                                                <span class="sr-only">{{ $i }} {{ Str::plural('star', $i) }}</span>
                                                <x-icon name="star" class="size-8 rounded transition-colors peer-focus-visible:outline-2 peer-focus-visible:outline-brand"
                                                        ::class="(hover || value) >= {{ $i }} ? 'fill-yellow-400 text-yellow-500' : 'text-slate-300'" />
                                            </label>
                                        @endfor
                                    </div>
                                    <x-form-error :messages="$errors->get('rating')" />
                                </fieldset>

                                <div x-cloak x-show="value > 0 && value <= low" class="mt-3">
                                    <label for="rating_comment_{{ $a->id }}" class="mb-1.5 block text-sm font-medium text-navy">Sorry to hear that. What went wrong? <span class="text-red-600" aria-hidden="true">*</span></label>
                                    <textarea id="rating_comment_{{ $a->id }}" name="rating_comment" rows="3" maxlength="1000" x-bind:required="value > 0 && value <= low"
                                              placeholder="Tell us what happened so we can make it right."
                                              class="block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-brand">{{ old('rating_comment') }}</textarea>
                                    <x-form-error :messages="$errors->get('rating_comment')" />
                                </div>
                                <x-button type="submit" class="mt-3 px-4 py-2" ::disabled="!value">Submit rating</x-button>
                            </form>
                        @endif
                    </x-card>
                </li>
            @empty
                <li><x-card><x-empty-state icon="clipboard-list" title="No past appointments" description="Completed visits and your ratings will appear here." class="py-6" /></x-card></li>
            @endforelse
        </ul>
    </section>
</x-layouts.app>
