<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => 'Appliance Repair Made Simple'])
</head>
<body class="overflow-x-hidden bg-canvas font-sans text-slate-800 antialiased"
      x-data="{ aboutOpen: false, menuOpen: false }" @keydown.escape.window="aboutOpen = false; menuOpen = false">

    {{-- Navigation --}}
    <header class="sticky top-0 z-40 border-b border-white/10 bg-navy/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="rounded-lg" aria-label="APPLIFix home"><x-logo light /></a>

            <nav class="hidden items-center gap-2 md:flex" aria-label="Primary">
                <button type="button" @click="aboutOpen = true" class="rounded-lg px-3 py-2 text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white">About Us</button>
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white">Sign In</a>
                <x-button variant="accent" :href="route('requests.create')" class="ml-1">Book a Repair</x-button>
            </nav>

            <button type="button" class="rounded-lg p-2 text-white hover:bg-white/10 md:hidden" @click="menuOpen = !menuOpen"
                    aria-label="Toggle menu" aria-controls="mobile-menu" :aria-expanded="menuOpen.toString()">
                <x-icon name="menu" x-show="!menuOpen" /><x-icon name="x" x-cloak x-show="menuOpen" />
            </button>
        </div>
        <nav id="mobile-menu" x-cloak x-show="menuOpen" class="space-y-1 border-t border-white/10 px-4 pb-4 pt-2 md:hidden" aria-label="Mobile">
            <button type="button" @click="aboutOpen = true; menuOpen = false" class="block w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-blue-100 hover:bg-white/10">About Us</button>
            <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-blue-100 hover:bg-white/10">Sign In</a>
            <x-button variant="accent" :href="route('requests.create')" class="mt-2 w-full">Book a Repair</x-button>
        </nav>
    </header>

    <main>
        {{-- Hero --}}
        <section class="bg-gradient-to-br from-navy via-navy to-blue-800 text-white">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:px-8 lg:py-24">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-cyan/30 bg-cyan/10 px-3.5 py-1.5 text-sm font-medium text-cyan">
                        <x-icon name="shield-check" class="size-4" /> Trusted Appliance Care
                    </span>
                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
                        Appliance Repair
                        <span class="bg-gradient-to-r from-cyan to-lavender bg-clip-text text-transparent">Made Simple</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-blue-100">
                        Book a certified technician in minutes, follow every step of your repair, and get your home running again without the phone tag.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <x-button variant="accent" :href="route('requests.create')" class="px-6 py-3">Book a Repair <x-icon name="arrow-right" class="size-4" /></x-button>
                        <x-button variant="outline-light" :href="route('requests.track')" class="px-6 py-3">Track a Request</x-button>
                    </div>

                    <h2 class="mt-10 text-sm font-medium text-blue-200">We repair and service</h2>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach (['Refrigerator', 'Washing Machine', 'Air Conditioner', 'Oven / Range', 'Dryer', 'Water Heater', 'Microwave'] as $appliance)
                            <li class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-sm text-blue-50">{{ $appliance }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Static tracking preview --}}
                <div class="rounded-2xl bg-white p-5 text-slate-800 shadow-2xl shadow-black/30 sm:p-6" aria-hidden="true">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium text-muted">Your request number</p>
                            <p class="mt-0.5 font-semibold text-navy">Your appliance</p>
                            <p class="text-sm text-muted">Repair, installation or maintenance</p>
                        </div>
                        <x-status-badge status="in_progress" />
                    </div>
                    <ol class="mt-5 space-y-4 border-t border-line pt-5">
                        @foreach ([['Submitted', 'We receive your request', true], ['Confirmed', 'A verified technician is assigned', true], ['In Progress', 'Work is underway', true], ['Completed', 'Final test and sign-off', false]] as [$step, $note, $done])
                            <li class="flex gap-3">
                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full {{ $done ? 'bg-brand text-white' : 'border-2 border-line' }}">
                                    @if ($done)<x-icon name="check" class="size-3" />@endif
                                </span>
                                <div>
                                    <p class="text-sm font-semibold {{ $done ? 'text-navy' : 'text-muted' }}">{{ $step }}</p>
                                    <p class="text-xs text-muted">{{ $note }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- Why choose --}}
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20" aria-labelledby="why-title">
            <h2 id="why-title" class="text-3xl font-bold tracking-tight text-navy">Why Choose APPLIFix?</h2>
            <p class="mt-2 max-w-xl text-muted">Everything you need to get an appliance fixed, in one place.</p>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Fast Booking', 'zap', 'Pick an appliance, a date and a time slot. Your request is in within minutes.', 'bg-blue-50 text-brand'],
                    ['Certified Technicians', 'badge-check', 'Every technician is verified, so you know who is coming to your door.', 'bg-cyan-50 text-cyan-700'],
                    ['Real-Time Tracking', 'map-pin', 'See each status change with notes and timestamps as work progresses.', 'bg-violet-50 text-lavender'],
                    ['Satisfaction Guarantee', 'smile', 'Not happy with the work? Tell us and we will make it right.', 'bg-green-50 text-green-700'],
                ] as [$name, $icon, $copy, $tone])
                    <x-card>
                        <span class="grid size-11 place-items-center rounded-xl {{ $tone }}"><x-icon :name="$icon" class="size-6" /></span>
                        <h3 class="mt-4 font-semibold text-navy">{{ $name }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $copy }}</p>
                    </x-card>
                @endforeach
            </div>
        </section>

        {{-- CTA --}}
        <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-20">
            <div class="rounded-3xl bg-gradient-to-r from-navy to-blue-800 px-6 py-12 text-center text-white sm:px-12">
                <h2 class="text-3xl font-bold tracking-tight">Ready to fix it?</h2>
                <p class="mx-auto mt-3 max-w-lg text-blue-100">Create a free account and book your first repair today.</p>
                <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                    <x-button variant="accent" :href="route('register')" class="px-6 py-3">Create an account</x-button>
                    <x-button variant="outline-light" :href="route('login')" class="px-6 py-3">Sign In</x-button>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-muted sm:flex-row sm:px-6 lg:px-8">
            <x-logo />
            <p>&copy; {{ date('Y') }} APPLIFix. All rights reserved.</p>
            <ul class="flex gap-5">
                <li><button type="button" @click="aboutOpen = true" class="rounded hover:text-brand">About Us</button></li>
                <li><a href="{{ route('login') }}" class="rounded hover:text-brand">Sign In</a></li>
            </ul>
        </div>
    </footer>

    {{-- About Us modal --}}
    <div x-cloak x-show="aboutOpen" class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="about-title">
        <div class="absolute inset-0 bg-navy/60" @click="aboutOpen = false" x-show="aboutOpen" x-transition.opacity></div>
        <div x-show="aboutOpen" x-transition x-trap.noscroll="aboutOpen"
             class="relative max-h-full w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
            <button type="button" @click="aboutOpen = false" class="absolute right-4 top-4 rounded-lg p-1.5 text-muted hover:bg-slate-100" aria-label="Close About Us">
                <x-icon name="x" />
            </button>
            <x-logo />
            <h2 id="about-title" class="mt-5 text-2xl font-bold text-navy">About APPLIFix</h2>
            <p class="mt-3 leading-relaxed text-slate-600">
                APPLIFix connects households with verified appliance technicians. We handle repairs, installations, preventive maintenance and cleaning for the appliances you rely on every day.
            </p>
            <p class="mt-3 leading-relaxed text-slate-600">
                Every request is tracked from submission to completion, so you always know what is happening and who is handling it.
            </p>
            <div class="mt-6 rounded-xl border border-line bg-slate-50 p-4">
                <h3 class="text-sm font-semibold text-navy">Contact us</h3>
                <ul class="mt-3 space-y-2.5 text-sm text-slate-700">
                    <li class="flex items-start gap-2.5"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand" /> <span><span class="font-medium">{{ config('shop.name') }}</span><br>{{ config('shop.address') }}</span></li>
                    <li class="flex items-center gap-2.5"><x-icon name="phone" class="size-4 shrink-0 text-brand" /> <a href="tel:{{ preg_replace('/[^\d+]/', '', config('shop.phone')) }}" class="rounded hover:underline">{{ config('shop.phone') }}</a></li>
                    <li class="flex items-center gap-2.5"><x-icon name="mail" class="size-4 shrink-0 text-brand" /> <a href="mailto:{{ config('shop.email') }}" class="rounded hover:underline">{{ config('shop.email') }}</a></li>
                    <li class="flex items-center gap-2.5"><x-icon name="clock" class="size-4 shrink-0 text-brand" /> {{ config('shop.hours') }}</li>
                </ul>
            </div>
            <div class="mt-6 flex justify-end">
                <x-button @click="aboutOpen = false">Got it</x-button>
            </div>
        </div>
    </div>
</body>
</html>
