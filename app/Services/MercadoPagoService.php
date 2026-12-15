<?php

namespace App\Services;

use App\Models\Arriendo;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MercadoPagoService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.mercadopago.token'));
    }

    /**
     * Crea o reutiliza una preferencia de Mercado Pago Checkout Pro en CLP.
     *
     * @return array{preference_id: string, init_point: string}
     */
    public function crearPreferencia(Arriendo $arriendo, string $tipo): array
    {
        if (!in_array($tipo, ['abono', 'saldo'], true)) {
            throw new RuntimeException('Tipo de cobro inválido.');
        }

        $existingPrefId = $tipo === 'abono'
            ? $arriendo->mp_preference_abono_id
            : $arriendo->mp_preference_saldo_id;
        $existingInitPoint = $tipo === 'abono'
            ? $arriendo->mp_init_point_abono
            : $arriendo->mp_init_point_saldo;

        if (!empty($existingPrefId) && !empty($existingInitPoint)) {
            return [
                'preference_id' => $existingPrefId,
                'init_point' => $existingInitPoint,
            ];
        }

        $token = config('services.mercadopago.token');
        if (empty($token)) {
            throw new RuntimeException('Falta configurar MERCADOPAGO_ACCESS_TOKEN en el archivo .env para generar links de pago.');
        }

        $monto = $tipo === 'abono' ? $arriendo->monto_abono : $arriendo->monto_saldo;
        $titulo = $tipo === 'abono'
            ? "Abono 50% Arriendo Juego Inflable - {$arriendo->cliente_nombre}"
            : "Saldo 50% Arriendo Juego Inflable - {$arriendo->cliente_nombre}";

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->post('https://api.mercadopago.com/checkout/preferences', [
                'items' => [
                    [
                        'title' => $titulo,
                        'quantity' => 1,
                        'currency_id' => 'CLP',
                        'unit_price' => (int) $monto,
                    ],
                ],
                'external_reference' => "arriendo_{$arriendo->id}_{$tipo}",
                'notification_url' => url('/api/webhooks/mercadopago'),
                'back_urls' => [
                    'success' => url('/'),
                    'failure' => url('/'),
                    'pending' => url('/'),
                ],
            ]);

        if (!$response->successful()) {
            $detail = $response->json('message') ?? 'Error al comunicarse con Mercado Pago.';
            throw new RuntimeException("Mercado Pago: {$detail}");
        }

        $preferenceId = (string) $response->json('id');
        $initPoint = (string) $response->json('init_point');

        if ($preferenceId === '' || $initPoint === '') {
            throw new RuntimeException('Mercado Pago no devolvió un link de pago válido.');
        }

        if ($tipo === 'abono') {
            $arriendo->mp_preference_abono_id = $preferenceId;
            $arriendo->mp_init_point_abono = $initPoint;
        } else {
            $arriendo->mp_preference_saldo_id = $preferenceId;
            $arriendo->mp_init_point_saldo = $initPoint;
        }
        $arriendo->save();

        return [
            'preference_id' => $preferenceId,
            'init_point' => $initPoint,
        ];
    }

    /**
     * Consulta el detalle de un pago en la API oficial de Mercado Pago.
     *
     * @return array<string, mixed>
     */
    public function consultarPago(string $paymentId): array
    {
        $token = config('services.mercadopago.token');
        if (empty($token)) {
            throw new RuntimeException('MERCADOPAGO_ACCESS_TOKEN no configurado.');
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->get("https://api.mercadopago.com/v1/payments/{$paymentId}");

        if (!$response->successful()) {
            throw new RuntimeException("No se pudo consultar el pago {$paymentId} en Mercado Pago.");
        }

        return $response->json() ?? [];
    }
}
