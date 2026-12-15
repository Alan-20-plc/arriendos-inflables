<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CrearAdminCommand extends Command
{
    protected $signature = 'app:crear-admin
                            {email? : Correo electrónico de la administradora}
                            {password? : Contraseña inicial (mínimo 8 caracteres)}
                            {--name=Administradora : Nombre del usuario}';

    protected $description = 'Crea o actualiza el usuario administrador inicial con contraseña hasheada';

    public function handle(): int
    {
        $email = $this->argument('email') ?? $this->ask('Correo electrónico de la administradora');
        $password = $this->argument('password') ?? $this->secret('Contraseña inicial (mínimo 8 caracteres)');
        $name = (string) $this->option('name');

        $email = mb_strtolower(trim((string) $email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('El correo electrónico no es válido.');
            return self::FAILURE;
        }

        if (mb_strlen((string) $password) < 8) {
            $this->error('La contraseña debe tener al menos 8 caracteres.');
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make((string) $password),
                'intentos_fallidos' => 0,
                'cuenta_bloqueada' => false,
                'email_verified_at' => now(),
            ]
        );

        $this->info("Usuario administrador listo: {$user->email} (contraseña hasheada y cuenta desbloqueada).");

        return self::SUCCESS;
    }
}
