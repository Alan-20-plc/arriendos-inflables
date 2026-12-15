<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = mb_strtolower(trim((string) env('ADMIN_EMAIL', '')));
        $password = (string) env('ADMIN_PASSWORD', '');

        if ($email === '' || $password === '') {
            $this->command?->warn('Define ADMIN_EMAIL y ADMIN_PASSWORD en .env o usa: php artisan app:crear-admin tu@correo.cl TuClaveSegura');
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administradora'),
                'password' => Hash::make($password),
                'intentos_fallidos' => 0,
                'cuenta_bloqueada' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
