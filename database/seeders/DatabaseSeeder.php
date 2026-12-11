<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            return;
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->name = env('ADMIN_NAME', $admin->name ?: 'Administrator');
        $admin->phone = env('ADMIN_PHONE', $admin->phone ?: '+63 000 000 0000');
        $admin->password = $password;
        $admin->email_verified_at = $admin->email_verified_at ?? now();

        $admin->forceFill([
            'role' => User::ROLE_ADMIN,
        ])->save();
    }
}