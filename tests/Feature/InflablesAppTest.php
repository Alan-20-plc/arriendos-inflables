<?php

namespace Tests\Feature;

use App\Models\Arriendo;
use App\Models\Configuracion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InflablesAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_home_page_loads_cleanly_without_simulation_or_tutorial(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Gestión de Arriendos');
        $response->assertSee('Config.');
        $response->assertSee('Compartir calendario');
        $response->assertSee('id="ia-widget"', false);
        $response->assertSee('fixed bottom-24 lg:bottom-6 right-4 lg:right-6 z-50', false);
        $response->assertDontSee('Simular pago recibido en vivo');
        $response->assertDontSee('Guía rápida en 3 pasos');
    }

    public function test_catalogo_juegos_crud_y_exportacion_csv(): void
    {
        $res = $this->postJson('/juegos', [
            'nombre' => 'Castillo Princesa',
            'tipo_equipo' => 'inflable',
            'precio_base' => 55000,
        ]);
        $res->assertStatus(201);
        $juegoId = $res->json('juego.id');

        $this->putJson("/juegos/{$juegoId}", [
            'nombre' => 'Castillo Princesa XL',
            'tipo_equipo' => 'pack',
            'precio_base' => 75000,
        ])->assertStatus(200)
          ->assertJsonPath('juego.precio_base', 75000);

        $this->patchJson("/juegos/{$juegoId}/toggle")
            ->assertStatus(200)
            ->assertJsonPath('juego.activo', false);

        $this->postJson('/arriendos', [
            'cliente_nombre' => 'Cliente CSV',
            'cliente_telefono' => '+56 9 1111 2222',
            'fecha_evento' => '2026-12-28',
            'hora_inicio' => '15:00',
            'direccion' => 'Av. Providencia 1234',
            'equipo' => 'pack',
            'precio_total' => 75000,
        ])->assertStatus(201);

        $csv = $this->get('/arriendos/exportar-csv?mes=12&anio=2026');
        $csv->assertStatus(200);
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->deleteJson("/juegos/{$juegoId}")->assertStatus(200);
    }

    public function test_configuracion_updates_banco_chile_and_dynamic_percentages(): void
    {
        $res = $this->putJson('/configuracion', [
            'banco_nombre' => 'Banco de Chile',
            'banco_titular' => 'Sofía Martínez',
            'banco_rut' => '18.234.567-8',
            'banco_tipo_cuenta' => 'Cuenta FAN',
            'banco_numero_cuenta' => '00-123-45678-90',
            'banco_correo' => 'sofia@ejemplo.cl',
            'banco_link_cobro' => 'https://pagoclick.bancochile.cl/test',
            'porcentaje_ella' => 60,
            'inversion_inicial' => 1800000,
            'whatsapp_contacto' => '+56 9 8765 4321',
        ]);

        $res->assertStatus(200);
        $res->assertJsonPath('configuracion.porcentaje_ella', 60);
        $res->assertJsonPath('configuracion.porcentaje_papa', 40);
        $res->assertJsonPath('configuracion.banco_tipo_cuenta', 'Cuenta FAN');
    }

    public function test_asistente_chat_sends_current_business_context_to_gemini(): void
    {
        config()->set('services.gemini.key', ' AIza-test-key ');

        Configuracion::actual()->update([
            'banco_titular' => 'Titular de Prueba',
            'banco_rut' => '11.111.111-1',
            'banco_numero_cuenta' => '123456789',
        ]);

        Arriendo::create([
            'cliente_nombre' => 'Cliente de Prueba',
            'cliente_telefono' => '+56 9 1111 2222',
            'fecha_evento' => '2026-12-28',
            'hora_inicio' => '15:00',
            'direccion' => 'Dirección de Prueba',
            'equipo' => 'inflable',
            'precio_total' => 50000,
            'monto_abono' => 25000,
            'monto_saldo' => 25000,
            'estado' => 'reservado',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => '¡Hola!']]]],
                ],
            ], 200),
        ]);

        $this->postJson('/asistente/chat', ['mensaje' => 'Ayúdame con una reserva'])
            ->assertOk()
            ->assertJsonPath('reply', '¡Hola!');

        Http::assertSent(function (ClientRequest $request): bool {
            $prompt = $request->data()['systemInstruction']['parts'][0]['text'];

            return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent'
                && $request->hasHeader('x-goog-api-key', 'AIza-test-key')
                && str_contains($prompt, 'Cliente de Prueba')
                && str_contains($prompt, 'Titular de Prueba')
                && str_contains($prompt, '123456789')
                && str_contains($prompt, 'inflable');
        });
    }

    public function test_asistente_chat_uses_gemini_api_for_aq_keys_and_returns_gemini_error_details(): void
    {
        config()->set('services.gemini.key', 'AQ.test-gemini-key');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent*' => Http::response([
                'error' => ['message' => 'La clave no tiene permisos.'],
            ], 403),
        ]);

        $this->postJson('/asistente/chat', ['mensaje' => 'Consulta de prueba'])
            ->assertStatus(502)
            ->assertJsonPath('reply', 'Error Gemini (403): La clave no tiene permisos.');

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent'
                && $request->hasHeader('x-goog-api-key', 'AQ.test-gemini-key')
        );
    }

    public function test_crud_arriendo_gasto_metodos_y_reparto_dinamico(): void
    {
        Configuracion::actual()->update([
            'porcentaje_ella' => 60,
            'porcentaje_papa' => 40,
            'inversion_inicial' => 1800000,
        ]);

        $create = $this->postJson('/arriendos', [
            'cliente_nombre' => 'Cliente Real',
            'cliente_telefono' => '+56 9 1111 2222',
            'fecha_evento' => '2026-12-28',
            'hora_inicio' => '15:00',
            'direccion' => 'Av. Providencia 1234',
            'equipo' => 'inflable',
            'precio_total' => 50000,
            'monto_abono' => 10000,
            'abono_pagado' => true,
            'metodo_pago_abono' => 'bancochile',
            'notas' => 'Castillo',
        ]);

        $create->assertStatus(201)
            ->assertJsonPath('arriendo.monto_abono', 10000)
            ->assertJsonPath('arriendo.monto_saldo', 40000);
        $arriendoId = $create->json('arriendo.id');

        $this->putJson("/arriendos/{$arriendoId}", [
            'cliente_nombre' => 'Cliente Editado',
            'cliente_telefono' => '+56 9 1111 2222',
            'fecha_evento' => '2026-12-28',
            'hora_inicio' => '16:00',
            'direccion' => 'Av. Providencia 1234',
            'equipo' => 'pack',
            'precio_total' => 60000,
            'monto_abono' => 20000,
            'notas' => 'Pack completo',
        ])->assertStatus(200)
            ->assertJsonPath('arriendo.equipo', 'pack')
            ->assertJsonPath('arriendo.monto_abono', 20000)
            ->assertJsonPath('arriendo.monto_saldo', 40000);

        $gastoRes = $this->postJson('/gastos', [
            'categoria' => 'bencina',
            'monto' => 10000,
            'fecha' => '2026-12-28',
            'descripcion' => 'Copec',
        ])->assertStatus(201);

        $gastoId = $gastoRes->json('gasto.id');

        $this->postJson("/arriendos/{$arriendoId}/confirmar-pago", [
            'tipo' => 'saldo',
            'metodo' => 'efectivo',
        ])->assertStatus(200)
            ->assertJsonPath('arriendo.estado', 'pagado')
            ->assertJsonPath('arriendo.metodo_pago_saldo', 'efectivo');

        $resumen = $this->getJson('/resumen?mes=12&anio=2026');
        $resumen->assertStatus(200);
        // 20000 (bancochile) + 40000 (efectivo) = 60000 - 10000 = 50000 => 60% = 30000 / 40% = 20000
        $resumen->assertJsonPath('resumen.dinero_recibido', 60000);
        $resumen->assertJsonPath('resumen.total_gastos', 10000);
        $resumen->assertJsonPath('resumen.ganancia_limpia', 50000);
        $resumen->assertJsonPath('resumen.parte_mia', 30000);
        $resumen->assertJsonPath('resumen.parte_papa', 20000);
        $resumen->assertJsonPath('resumen.desglose_metodos.bancochile', 20000);
        $resumen->assertJsonPath('resumen.desglose_metodos.efectivo', 40000);
        $resumen->assertJsonPath('resumen.desglose_metodos.mercadopago', 0);
        $resumen->assertJsonPath('resumen.inversion.recuperado', 30000);
        $resumen->assertJsonPath('resumen.inversion.faltante', 1770000);

        $this->deleteJson("/gastos/{$gastoId}")->assertStatus(200);
        $this->deleteJson("/arriendos/{$arriendoId}")->assertStatus(200);
    }

    public function test_disponibilidad_publica_muestra_estados_sin_datos_privados(): void
    {
        Configuracion::actual()->update(['whatsapp_contacto' => '+56 9 8888 9999']);

        Arriendo::create([
            'cliente_nombre' => 'Nombre Privado Secreto',
            'cliente_telefono' => '+56 9 1234 5678',
            'fecha_evento' => '2026-12-20',
            'hora_inicio' => '15:00',
            'direccion' => 'Dirección Privada 123',
            'equipo' => 'inflable',
            'precio_total' => 50000,
            'monto_abono' => 25000,
            'monto_saldo' => 25000,
            'abono_pagado' => true,
            'saldo_pagado' => false,
            'estado' => 'reservado',
        ]);

        Arriendo::create([
            'cliente_nombre' => 'Otro Cliente Privado',
            'cliente_telefono' => '+56 9 9876 5432',
            'fecha_evento' => '2026-12-21',
            'hora_inicio' => '15:00',
            'direccion' => 'Dirección Privada 456',
            'equipo' => 'pack',
            'precio_total' => 70000,
            'monto_abono' => 35000,
            'monto_saldo' => 35000,
            'abono_pagado' => true,
            'saldo_pagado' => false,
            'estado' => 'reservado',
        ]);

        $res = $this->get('/disponibilidad?mes=12&anio=2026');
        $res->assertStatus(200);
        $res->assertSee('Disponibilidad de Arriendos');
        $res->assertSee('Disponible: Solo Trampolín');
        $res->assertSee('Fecha reservada por completo');
        $res->assertDontSee('Nombre Privado Secreto');
        $res->assertDontSee('50000');
    }

    public function test_mercadopago_link_generation_and_webhook_approval(): void
    {
        config()->set('services.mercadopago.token', 'TEST_MP_TOKEN');

        $arriendo = Arriendo::create([
            'cliente_nombre' => 'María González',
            'cliente_telefono' => '+56 9 8888 7777',
            'fecha_evento' => '2026-12-30',
            'hora_inicio' => '15:00',
            'direccion' => 'Ñuñoa 456',
            'equipo' => 'pack',
            'precio_total' => 70000,
            'monto_abono' => 35000,
            'monto_saldo' => 35000,
            'abono_pagado' => false,
            'saldo_pagado' => false,
            'estado' => 'pendiente',
        ]);

        Http::fake([
            'https://api.mercadopago.com/checkout/preferences' => Http::response([
                'id' => 'pref_123456',
                'init_point' => 'https://www.mercadopago.cl/checkout/v1/redirect?pref_id=pref_123456',
            ], 201),
            'https://api.mercadopago.com/v1/payments/999888777' => Http::response([
                'id' => 999888777,
                'status' => 'approved',
                'external_reference' => "arriendo_{$arriendo->id}_abono",
            ], 200),
        ]);

        $this->postJson("/arriendos/{$arriendo->id}/link-pago", ['tipo' => 'abono'])
            ->assertStatus(200)
            ->assertJsonPath('preference_id', 'pref_123456');

        $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '999888777'],
        ])->assertStatus(200)
            ->assertJsonPath('estado', 'reservado');

        $arriendo->refresh();
        $this->assertTrue($arriendo->abono_pagado);
        $this->assertSame('mercadopago', $arriendo->metodo_pago_abono);
        $this->assertSame('999888777', $arriendo->mp_payment_abono_id);
    }
}
