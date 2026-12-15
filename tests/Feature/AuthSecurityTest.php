<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RecuperarContrasenaNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_hashed_and_strictly_locked_on_third_failed_attempt_with_recovery_email(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Administradora',
            'email' => 'admin@inflables.cl',
            'password' => Hash::make('ClaveSegura123'),
        ]);

        // Regla 1: nunca en texto plano
        $this->assertNotSame('ClaveSegura123', $user->password);
        $this->assertTrue(Hash::check('ClaveSegura123', $user->password));

        // Intento 1 fallido
        $this->post('/login', [
            'email' => 'admin@inflables.cl',
            'password' => 'Incorrecta1',
        ])->assertSessionHasErrors('password');

        $user->refresh();
        $this->assertSame(1, $user->intentos_fallidos);
        $this->assertFalse($user->cuenta_bloqueada);

        // Intento 2 fallido
        $this->post('/login', [
            'email' => 'admin@inflables.cl',
            'password' => 'Incorrecta2',
        ])->assertSessionHasErrors('password');

        $user->refresh();
        $this->assertSame(2, $user->intentos_fallidos);
        $this->assertFalse($user->cuenta_bloqueada);

        // Intento 3 fallido -> bloqueo estricto + envío automático de correo de recuperación
        $this->post('/login', [
            'email' => 'admin@inflables.cl',
            'password' => 'Incorrecta3',
        ])->assertSessionHasErrors('email');

        $user->refresh();
        $this->assertSame(3, $user->intentos_fallidos);
        $this->assertTrue($user->cuenta_bloqueada);
        $this->assertGuest();

        $capturedToken = null;
        Notification::assertSentTo($user, RecuperarContrasenaNotification::class, function ($notification) use (&$capturedToken) {
            $capturedToken = $notification->token;
            return true;
        });
        $this->assertNotNull($capturedToken);

        // Regla 2: Mientras cuenta_bloqueada sea true, impide el acceso incluso con la contraseña correcta
        $this->post('/login', [
            'email' => 'admin@inflables.cl',
            'password' => 'ClaveSegura123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Regla 3: Al restablecer contraseña mediante enlace, guarda con Hash::make, reinicia intentos y desbloquea
        $this->post('/restablecer-clave', [
            'token' => $capturedToken,
            'email' => 'admin@inflables.cl',
            'password' => 'NuevaClave2026',
            'password_confirmation' => 'NuevaClave2026',
        ])->assertRedirect('/login');

        $user->refresh();
        $this->assertSame(0, $user->intentos_fallidos);
        $this->assertFalse($user->cuenta_bloqueada);
        $this->assertTrue(Hash::check('NuevaClave2026', $user->password));

        // Puede iniciar sesión nuevamente con la nueva contraseña
        $this->post('/login', [
            'email' => 'admin@inflables.cl',
            'password' => 'NuevaClave2026',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_crear_admin_command_creates_hashed_user(): void
    {
        $this->artisan('app:crear-admin', [
            'email' => 'duena@inflables.cl',
            'password' => 'MiClaveReal99',
            '--name' => 'Sofía',
        ])->assertSuccessful();

        $user = User::where('email', 'duena@inflables.cl')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('MiClaveReal99', $user->password));
        $this->assertSame(0, $user->intentos_fallidos);
        $this->assertFalse($user->cuenta_bloqueada);
    }
}
