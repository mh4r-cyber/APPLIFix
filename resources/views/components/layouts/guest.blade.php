@props(['title' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen overflow-x-hidden bg-canvas font-sans text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        <aside class="relative hidden overflow-hidden bg-gradient-to-br from-navy via-navy to-blue-800 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ route('home') }}" class="w-fit rounded-lg" aria-label="APPLIFix home"><x-logo light /></a>
            <div>
                <p class="max-w-sm text-3xl font-bold leading-tight tracking-tight">Your appliances, back in working order.</p>
                <ul class="mt-8 space-y-4 text-sm text-blue-100">
                    @foreach (['Book a repair in under two minutes', 'Follow every step from request to completion', 'Rate your technician after the visit'] as $point)
                        <li class="flex items-center gap-3">
                            <span class="grid size-6 place-items-center rounded-full bg-cyan/20 text-cyan"><x-icon name="check" class="size-3.5" /></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <p class="text-xs text-blue-200/70">&copy; {{ date('Y') }} APPLIFix</p>
        </aside>

        <main class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-block rounded-lg lg:hidden" aria-label="APPLIFix home"><x-logo /></a>
                <x-card class="sm:p-8">
                    {{ $slot }}
                </x-card>
            </div>
        </main>
    </div>
</body>
</html>
