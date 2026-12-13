<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_INITIAL_EMAIL', 'admin@pusatgta6.id');
        $password = (string) env('ADMIN_INITIAL_PASSWORD', app()->isProduction() ? '' : 'PusatGTA6!Admin2026');

        if ($email === '' || $password === '') {
            $this->command?->warn('ADMIN_INITIAL_EMAIL atau ADMIN_INITIAL_PASSWORD belum diatur di .env. AdminUserSeeder dilewati.');

            return;
        }

        $admin = User::query()->where('email', $email)->first();

        if ($admin === null) {
            $admin = new User([
                'name' => 'Admin PusatGTA6',
                'username' => 'admin-pusat',
                'email' => $email,
                'password' => Hash::make($password),
                'bio' => 'Pengelola utama & kurator konten portal komunitas PusatGTA6.id.',
            ]);
            $admin->forceFill([
                'email_verified_at' => now(),
                'role' => UserRole::Admin,
                'reputation_points' => 1500,
                'is_banned' => false,
            ])->save();
        }
    }
}
