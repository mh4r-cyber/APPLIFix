<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates or updates the administrator account ONLY. There is no sample data:
     * customers register themselves and the admin adds real technicians
     * from Admin > Technicians.
     *
     * Default login (CHANGE THE PASSWORD after your first sign-in):
     *   admin@applifix.test / password
     * Override with ADMIN_NAME, ADMIN_EMAIL, ADMIN_PHONE, ADMIN_PASSWORD in .env before seeding.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@applifix.test');
        $password = env('ADMIN_PASSWORD', 'password');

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