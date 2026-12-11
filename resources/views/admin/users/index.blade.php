<x-layouts.admin title="Users">
    <h2 class="text-2xl font-bold tracking-tight text-navy">Users</h2>
    <p class="mt-1 text-muted">Customers registered on APPLIFix.</p>

    <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="q" class="mb-1.5 block text-sm font-medium text-navy">Search</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Name, email or phone" class="block w-full rounded-xl border border-line bg-white py-2.5 pl-10 pr-3.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-brand">
            </div>
        </div>
        <div class="flex gap-2"><x-button type="submit">Search</x-button>@if (filled(request('q')))<x-button variant="secondary" :href="route('admin.users.index')">Clear</x-button>@endif</div>
    </form>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @if ($users->count())
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Users</caption>
                    <thead class="border-b border-line bg-slate-50 text-xs font-semibold text-muted">
                        <tr>@foreach (['Name', 'Email', 'Phone', 'Requests', 'Joined', 'Chat'] as $c)<th scope="col" class="px-4 py-3 first:pl-6 last:pr-6">{{ $c }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($users as $u)
                            <tr class="hover:bg-slate-50">
                                <th scope="row" class="py-4 pl-6 pr-4 font-semibold text-navy">{{ $u->name }}</th>
                                <td class="px-4 py-4 text-slate-700">{{ $u->email }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $u->phone }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $u->requests_count }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $u->joined->format('M d, Y') }}</td>
                                <td class="py-4 pl-4 pr-6"><a href="{{ route('admin.support.show', $u->id) }}" class="inline-flex items-center gap-1 rounded font-semibold text-brand hover:underline"><x-icon name="message-circle" class="size-4" />Message<span class="sr-only"> {{ $u->name }}</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <ul class="divide-y divide-line md:hidden">
                @foreach ($users as $u)
                    <li class="p-4"><p class="font-semibold text-navy">{{ $u->name }}</p><p class="text-sm text-slate-700">{{ $u->email }}</p><p class="mt-1 text-sm text-muted">{{ $u->phone }} &middot; {{ $u->requests_count }} requests &middot; Joined {{ $u->joined->format('M d, Y') }}</p><a href="{{ route('admin.support.show', $u->id) }}" class="mt-2 inline-flex items-center gap-1 rounded text-sm font-semibold text-brand hover:underline"><x-icon name="message-circle" class="size-4" />Message</a></li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="users" title="No users found" description="Customers appear here after they create an account."><x-button variant="secondary" :href="route('admin.users.index')">Clear search</x-button></x-empty-state>
        @endif
    </x-card>
</x-layouts.admin>
