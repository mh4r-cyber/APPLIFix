<x-layouts.guest title="Create account">
    <h1 class="text-2xl font-bold text-navy">Create your account</h1>
    <p class="mt-1 text-sm text-muted">Book repairs and follow every step in one place.</p>

    @if ($errors->any())
        <div role="alert" class="mt-5 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
            <x-icon name="alert-circle" class="mt-0.5 size-4 shrink-0" />
            <p>Your account was not created. Fix the highlighted fields and try again.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <x-input label="Full name" name="name" required autocomplete="name" autofocus />
        <x-input label="Email" name="email" type="email" required autocomplete="username" />
        <x-input label="Phone number" name="phone" type="tel" required autocomplete="tel" placeholder="+63 917 000 0000" />
        <x-input label="Password" name="password" type="password" required autocomplete="new-password" hint="Use at least 8 characters." :toggle-password="true" />
        <x-input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" :toggle-password="true" />

        <x-button type="submit" class="w-full" ::disabled="submitting">
            <span x-text="submitting ? 'Creating account…' : 'Create account'">Create account</span>
        </x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Already have an account? <a href="{{ route('login') }}" class="rounded font-semibold text-brand hover:underline">Sign in</a>
    </p>
</x-layouts.guest>
