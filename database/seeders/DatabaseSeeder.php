<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates the administrator account ONLY. There is no sample data:
     * customers register themselves and the admin adds real technicians
     * from Admin > Technicians.
     *
     * Default login (CHANGE THE PASSWORD after your first sign-in):
     *   admin@applifix.test / password
     * Override with ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD in .env before seeding.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@applifix.test')]);

        if (! $admin->exists) {
            $admin->forceFill([
                'name' => env('ADMIN_NAME', 'Administrator'),
                'phone' => env('ADMIN_PHONE', '+63 000 000 0000'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
