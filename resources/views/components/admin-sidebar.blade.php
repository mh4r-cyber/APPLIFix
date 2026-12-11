@props(['mobile' => false, 'user'])
@php
    $nav = [
        ['Dashboard', 'admin.dashboard', 'layout-dashboard', ['admin.dashboard']],
        ['Requests', 'admin.requests.index', 'clipboard-list', ['admin.requests.*']],
        ['Technicians', 'admin.technicians.index', 'wrench', ['admin.technicians.*']],
        ['Appointments', 'admin.appointments.index', 'calendar', ['admin.appointments.*']],
        ['Users', 'admin.users.index', 'users', ['admin.users.*']],
        ['Support Chat', 'admin.support.index', 'message-circle', ['admin.support.*'], \App\Models\ChatMessage::unreadForStaff()],
    ];
    $initials = collect(explode(' ', $user->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<div class="flex h-full w-60 flex-col bg-navy text-white">
    <div class="flex h-16 shrink-0 items-center justify-between px-5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-lg" aria-label="APPLIFix admin dashboard">
            <x-logo light />
        </a>
        @if ($mobile)
            <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-blue-100 hover:bg-white/10" aria-label="Close navigation"><x-icon name="x" /></button>
        @endif
    </div>
    <p class="px-6 text-[11px] font-semibold uppercase tracking-wider text-lavender">Admin console</p>

    <nav class="mt-2 flex-1 space-y-1 overflow-y-auto px-3 py-2" aria-label="Admin">
        @foreach ($nav as $item)
            @php
                [$label, $route, $icon, $patterns] = $item;
                $badge = $item[4] ?? 0;
                $active = request()->routeIs(...$patterns);
            @endphp
            <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
               class="relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $active ? 'bg-white/10 text-white' : 'text-blue-100/80 hover:bg-white/5 hover:text-white' }}">
                @if ($active)<span class="absolute inset-y-2 left-0 w-1 rounded-r bg-lavender" aria-hidden="true"></span>@endif
                <x-icon :name="$icon" class="size-5 shrink-0" />
                <span class="flex-1">{{ $label }}</span>
                @if ($badge > 0)
                    <span class="grid min-w-5 place-items-center rounded-full bg-lavender px-1.5 text-[11px] font-bold leading-5 text-white" aria-label="{{ $badge }} unread messages">{{ $badge > 9 ? '9+' : $badge }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-lavender to-brand text-sm font-semibold" aria-hidden="true">{{ $initials }}</span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                <p class="truncate text-xs text-blue-100/70">{{ $user->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="rounded-lg p-2 text-blue-100 hover:bg-white/10 hover:text-white" aria-label="Sign out"><x-icon name="log-out" class="size-4" /></button>
            </form>
        </div>
    </div>
</div>
