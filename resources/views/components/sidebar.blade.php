@props(['mobile' => false])
@php
    $nav = [
        ['Dashboard', 'dashboard', 'layout-dashboard', ['dashboard']],
        ['New Request', 'requests.create', 'plus', ['requests.create']],
        ['My Requests', 'requests.index', 'clipboard-list', ['requests.index', 'requests.show']],
        ['Track Request', 'requests.track', 'map-pin', ['requests.track']],
        ['Appointments', 'appointments.index', 'calendar', ['appointments.*']],
        ['Customer Service', 'support.index', 'message-circle', ['support.*'], \App\Models\ChatMessage::unreadForCustomer($authUser->id)],
    ];
    $initials = collect(explode(' ', $authUser->name ?? 'U'))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<div class="flex h-full w-60 flex-col bg-navy text-white">
    <div class="flex h-16 shrink-0 items-center justify-between px-5">
        <a href="{{ route('dashboard') }}" class="rounded-lg" aria-label="APPLIFix dashboard"><x-logo light /></a>
        @if ($mobile)
            <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-blue-100 hover:bg-white/10" aria-label="Close navigation">
                <x-icon name="x" />
            </button>
        @endif
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Main">
        @foreach ($nav as $item)
            @php
                [$label, $route, $icon, $patterns] = $item;
                $badge = $item[4] ?? 0;
                $active = request()->routeIs(...$patterns);
            @endphp
            <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
               class="relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $active ? 'bg-white/10 text-white' : 'text-blue-100/80 hover:bg-white/5 hover:text-white' }}">
                @if ($active)<span class="absolute inset-y-2 left-0 w-1 rounded-r bg-cyan" aria-hidden="true"></span>@endif
                <x-icon :name="$icon" class="size-5 shrink-0" />
                <span class="flex-1">{{ $label }}</span>
                @if ($badge > 0)
                    <span class="grid min-w-5 place-items-center rounded-full bg-cyan px-1.5 text-[11px] font-bold leading-5 text-navy" aria-label="{{ $badge }} unread messages">{{ $badge > 9 ? '9+' : $badge }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-lavender text-sm font-semibold" aria-hidden="true">{{ $initials }}</span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold">{{ $authUser->name }}</p>
                <p class="truncate text-xs text-blue-100/70">{{ $authUser->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg p-2 text-blue-100 hover:bg-white/10 hover:text-white" aria-label="Sign out">
                    <x-icon name="log-out" class="size-4" />
                </button>
            </form>
        </div>
    </div>
</div>
