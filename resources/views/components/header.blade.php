@props(['title' => '', 'user' => null, 'admin' => false])
@php $u = $user ?? $authUser; @endphp
<header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
    <button type="button" @click="sidebarOpen = true" class="-ml-1 rounded-lg p-2 text-navy hover:bg-slate-100 lg:hidden"
            aria-label="Open navigation" aria-controls="mobile-sidebar" :aria-expanded="sidebarOpen.toString()">
        <x-icon name="menu" />
    </button>

    <h1 class="truncate text-lg font-semibold text-navy">{{ $title }}</h1>
    @if ($admin)<span class="rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-800 ring-1 ring-inset ring-violet-200">Admin</span>@endif

    <div class="ml-auto flex items-center gap-3">
        <span class="hidden items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-800 sm:inline-flex">
            <span class="size-2 rounded-full bg-success" aria-hidden="true"></span>
            All systems operational
        </span>

        <div class="relative" x-data="{ open: false }" @keydown.escape="open = false" @click.outside="open = false">
            <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-xl py-1 pl-1 pr-2 hover:bg-slate-100"
                    aria-haspopup="menu" :aria-expanded="open.toString()">
                <span class="grid size-8 place-items-center rounded-full bg-gradient-to-br from-brand to-lavender text-xs font-semibold text-white" aria-hidden="true">
                    {{ collect(explode(' ', $u->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                </span>
                <span class="hidden max-w-32 truncate text-sm font-medium text-navy md:block">{{ $u->name }}</span>
                <x-icon name="chevron-down" class="size-4 text-muted" />
            </button>
            <div x-cloak x-show="open" x-transition.opacity.duration.100ms role="menu"
                 class="absolute right-0 mt-2 w-60 rounded-xl border border-line bg-white p-1.5 shadow-card">
                <div class="px-3 py-2">
                    <p class="truncate text-sm font-semibold text-navy">{{ $u->name }}</p>
                    <p class="truncate text-xs text-muted">{{ $u->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-line pt-1.5">
                    @csrf
                    <button type="submit" role="menuitem" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <x-icon name="log-out" class="size-4" /> Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
