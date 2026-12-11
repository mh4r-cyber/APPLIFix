<x-layouts.guest title="Sign in">
    <h1 class="text-2xl font-bold text-navy">Sign in to your account</h1>
    <p class="mt-1 text-sm text-muted">Track requests and manage your appointments.</p>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="mt-5 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
            <x-icon name="alert-circle" class="mt-0.5 size-4 shrink-0" />
            <p>We could not sign you in. Check the fields below and try again.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <x-input label="Email" name="email" type="email" required autocomplete="username" autofocus />
        <x-input label="Password" name="password" type="password" required autocomplete="current-password" :toggle-password="true" />

        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-brand" @checked(old('remember'))>
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="rounded text-sm font-medium text-brand hover:underline">Forgot password?</a>
        </div>

        <x-button type="submit" class="w-full" ::disabled="submitting">
            <span x-text="submitting ? 'Signing in…' : 'Sign In'">Sign In</span>
        </x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        New to APPLIFix? <a href="{{ route('register') }}" class="rounded font-semibold text-brand hover:underline">Create an account</a>
    </p>
</x-layouts.guest>
