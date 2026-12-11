<x-layouts.guest title="Choose a new password">
    <h1 class="text-2xl font-bold text-navy">Choose a new password</h1>
    <p class="mt-1 text-sm text-muted">Use at least 8 characters.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input label="Email" name="email" type="email" required autocomplete="username" :value="$email" />
        <x-input label="New password" name="password" type="password" required autocomplete="new-password" :toggle-password="true" />
        <x-input label="Confirm new password" name="password_confirmation" type="password" required autocomplete="new-password" :toggle-password="true" />
        <x-button type="submit" class="w-full">Reset password</x-button>
    </form>
</x-layouts.guest>
