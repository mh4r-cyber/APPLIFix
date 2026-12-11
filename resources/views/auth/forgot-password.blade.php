<x-layouts.guest title="Reset password">
    <h1 class="text-2xl font-bold text-navy">Reset your password</h1>
    <p class="mt-1 text-sm text-muted">Enter your email and we will send you a reset link.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf
        <x-input label="Email" name="email" type="email" required autofocus />
        <x-button type="submit" class="w-full">Send reset link</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        <a href="{{ route('login') }}" class="rounded font-semibold text-brand hover:underline">Back to sign in</a>
    </p>
</x-layouts.guest>
