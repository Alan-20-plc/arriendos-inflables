<?php

namespace App\Http\Controllers;

use App\Models\Arriendo;
use App\Services\MercadoPagoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class ArriendoController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cliente_nombre' => ['required', 'string', 'max:120'],
            'cliente_telefono' => ['required', 'string', 'max:30'],
            'fecha_evento' => ['required', 'date'],
            'hora_inicio' => ['required', 'string', 'max:10'],
            'direccion' => ['required', 'string', 'max:255'],
            'equipo' => ['required', 'in:pack,inflable,trampolin'],
            'precio_total' => ['required', 'integer', 'min:1000'],
            'abono_pagado' => ['sometimes', 'boolean'],
            'metodo_pago_abono' => ['nullable', 'in:bancochile,mercadopago,efectivo'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ]);

        $precioTotal = (int) $validated['precio_total'];
        $montoAbono = (int) round($precioTotal / 2);
        $montoSaldo = $precioTotal - $montoAbono;
        $abonoPagado = (bool) ($validated['abono_pagado'] ?? false);

        $arriendo = new Arriendo([
            'cliente_nombre' => $validated['cliente_nombre'],
            'cliente_telefono' => $validated['cliente_telefono'],
            'fecha_evento' => $validated['fecha_evento'],
            'hora_inicio' => $validated['hora_inicio'],
            'direccion' => $validated['direccion'],
            'equipo' => $validated['equipo'],
            'precio_total' => $precioTotal,
            'monto_abono' => $montoAbono,
            'monto_saldo' => $montoSaldo,
            'abono_pagado' => $abonoPagado,
            'saldo_pagado' => false,
            'metodo_pago_abono' => $abonoPagado ? ($validated['metodo_pago_abono'] ?? 'bancochile') : null,
            'notas' => $validated['notas'] ?? null,
        ]);

        $arriendo->recalcularEstado();
        $arriendo->save();

        return response()->json([
            'ok' => true,
            'message' => 'Arriendo guardado correctamente.',
            'arriendo' => $arriendo,
        ], 201);
    }

    public function update(Request $request, Arriendo $arriendo): JsonResponse
    {
        $validated = $request->validate([
            'cliente_nombre' => ['required', 'string', 'max:120'],
            'cliente_telefono' => ['required', 'string', 'max:30'],
            'fecha_evento' => ['required', 'date'],
            'hora_inicio' => ['required', 'string', 'max:10'],
            'direccion' => ['required', 'string', 'max:255'],
            'equipo' => ['required', 'in:pack,inflable,trampolin'],
            'precio_total' => ['required', 'integer', 'min:1000'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ]);

        $precioTotal = (int) $validated['precio_total'];
        if ($precioTotal !== $arriendo->precio_total) {
            $montoAbono = (int) round($precioTotal / 2);
            $montoSaldo = $precioTotal - $montoAbono;
            $arriendo->precio_total = $precioTotal;
            $arriendo->monto_abono = $montoAbono;
            $arriendo->monto_saldo = $montoSaldo;

            if (!$arriendo->abono_pagado) {
                $arriendo->mp_preference_abono_id = null;
                $arriendo->mp_init_point_abono = null;
            }
            if (!$arriendo->saldo_pagado) {
                $arriendo->mp_preference_saldo_id = null;
                $arriendo->mp_init_point_saldo = null;
            }
        }

        $arriendo->fill([
            'cliente_nombre' => $validated['cliente_nombre'],
            'cliente_telefono' => $validated['cliente_telefono'],
            'fecha_evento' => $validated['fecha_evento'],
            'hora_inicio' => $validated['hora_inicio'],
            'direccion' => $validated['direccion'],
            'equipo' => $validated['equipo'],
            'notas' => $validated['notas'] ?? null,
        ]);

        $arriendo->recalcularEstado();
        $arriendo->save();

        return response()->json([
            'ok' => true,
            'message' => 'Arriendo actualizado correctamente.',
            'arriendo' => $arriendo,
        ]);
    }

    public function generarLinkPago(Request $request, Arriendo $arriendo, MercadoPagoService $mp): JsonResponse
    {
        $validated = $request->validate([
            'tipo' => ['required', 'in:abono,saldo'],
        ]);

        try {
            $result = $mp->crearPreferencia($arriendo, $validated['tipo']);

            return response()->json([
                'ok' => true,
                'init_point' => $result['init_point'],
                'preference_id' => $result['preference_id'],
                'arriendo' => $arriendo->fresh(),
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function confirmarPago(Request $request, Arriendo $arriendo): JsonResponse
    {
        $validated = $request->validate([
            'tipo' => ['required', 'in:abono,saldo'],
            'metodo' => ['required', 'in:bancochile,mercadopago,efectivo'],
        ]);

        $tipo = $validated['tipo'];
        $metodo = $validated['metodo'];

        if ($tipo === 'abono') {
            if ($arriendo->abono_pagado) {
                return response()->json([
                    'ok' => false,
                    'message' => 'El abono ya fue registrado como pagado.',
                ], 422);
            }
            $arriendo->abono_pagado = true;
            $arriendo->metodo_pago_abono = $metodo;
            $concepto = 'Abono (50%)';
            $monto = $arriendo->monto_abono;
        } else {
            if ($arriendo->saldo_pagado) {
                return response()->json([
                    'ok' => false,
                    'message' => 'El saldo ya fue registrado como pagado.',
                ], 422);
            }
            $arriendo->saldo_pagado = true;
            $arriendo->metodo_pago_saldo = $metodo;
            $concepto = 'Saldo (50%)';
            $monto = $arriendo->monto_saldo;
        }

        $arriendo->recalcularEstado();
        $arriendo->save();

        $nombreMetodo = match ($metodo) {
            'bancochile' => 'Banco de Chile',
            'mercadopago' => 'Mercado Pago',
            'efectivo' => 'Efectivo',
        };

        return response()->json([
            'ok' => true,
            'message' => "{$concepto} confirmado por {$nombreMetodo}.",
            'monto_pagado' => $monto,
            'arriendo' => $arriendo,
        ]);
    }

    public function destroy(Arriendo $arriendo): JsonResponse
    {
        $arriendo->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Arriendo eliminado.',
        ]);
    }
}
