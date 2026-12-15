<?php

namespace App\Http\Controllers;

use App\Models\Arriendo;
use App\Services\MercadoPagoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebhookPagoController extends Controller
{
    /**
     * Webhook oficial de Mercado Pago (POST /api/webhooks/mercadopago).
     * Excluido de verificación CSRF.
     */
    public function mercadopago(Request $request, MercadoPagoService $mp): JsonResponse
    {
        $type = $request->input('type') ?? $request->input('topic');
        $paymentId = $request->input('data.id') ?? $request->input('id');

        if ($type !== 'payment' || empty($paymentId)) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        try {
            $payment = $mp->consultarPago((string) $paymentId);
        } catch (Throwable $e) {
            Log::warning('Error consultando pago en Mercado Pago', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }

        if (($payment['status'] ?? null) !== 'approved') {
            return response()->json([
                'ok' => true,
                'status' => $payment['status'] ?? 'unknown',
            ]);
        }

        $externalReference = (string) ($payment['external_reference'] ?? '');
        if (!preg_match('/^arriendo_(\d+)_(abono|saldo)$/', $externalReference, $matches)) {
            return response()->json([
                'ok' => true,
                'ignored' => true,
                'reason' => 'external_reference_unrecognized',
            ]);
        }

        $arriendoId = (int) $matches[1];
        $tipo = $matches[2];

        $arriendo = Arriendo::find($arriendoId);
        if (!$arriendo) {
            return response()->json(['ok' => false, 'message' => 'Arriendo no encontrado.'], 404);
        }

        if ($tipo === 'abono') {
            $arriendo->abono_pagado = true;
            $arriendo->metodo_pago_abono = 'mercadopago';
            $arriendo->mp_payment_abono_id = (string) $paymentId;
        } else {
            $arriendo->saldo_pagado = true;
            $arriendo->metodo_pago_saldo = 'mercadopago';
            $arriendo->mp_payment_saldo_id = (string) $paymentId;
        }

        $arriendo->recalcularEstado();
        $arriendo->save();

        return response()->json([
            'ok' => true,
            'arriendo_id' => $arriendo->id,
            'tipo' => $tipo,
            'estado' => $arriendo->estado,
        ]);
    }
}
