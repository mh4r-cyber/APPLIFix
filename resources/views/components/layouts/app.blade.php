@props(['title' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen overflow-x-hidden bg-canvas font-sans text-slate-800 antialiased"
      x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#main" class="sr-only rounded-lg bg-white px-4 py-2 font-semibold text-brand focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60]">Skip to main content</a>

    {{-- Desktop sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-60 lg:block" aria-label="Sidebar">
        <x-sidebar />
    </aside>

    {{-- Mobile off-canvas sidebar --}}
    <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Navigation" id="mobile-sidebar">
        <div class="absolute inset-0 bg-navy/60" @click="sidebarOpen = false" x-show="sidebarOpen" x-transition.opacity></div>
        <div class="absolute inset-y-0 left-0 w-60 shadow-xl" x-show="sidebarOpen"
             x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             x-trap.noscroll="sidebarOpen">
            <x-sidebar mobile />
        </div>
    </div>

    <div class="lg:pl-60">
        <x-header :title="$title" />
        <main id="main" class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <x-flash-message />
            {{ $slot }}
        </main>
    </div>
</body>
</html>
