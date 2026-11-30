<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /** Membuat (atau memperbarui) akun admin dari ADMIN_EMAIL, ADMIN_PASSWORD, ADMIN_NAME di .env. */
    public function run(): void
    {
        $email = config('resale.admin.email');
        $password = config('resale.admin.password');

        if (! $email || ! $password) {
            $this->command?->error('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env, lalu jalankan: php artisan config:clear');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('resale.admin.name', 'Admin'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ],
        );

        $this->command?->info("Akun admin siap: {$email}");
    }
}