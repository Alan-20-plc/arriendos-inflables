<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'banco_nombre' => ['required', 'string', 'max:100'],
            'banco_titular' => ['nullable', 'string', 'max:150'],
            'banco_rut' => ['nullable', 'string', 'max:30'],
            'banco_tipo_cuenta' => ['required', 'in:Cuenta Corriente,Cuenta FAN,Cuenta Vista'],
            'banco_numero_cuenta' => ['nullable', 'string', 'max:60'],
            'banco_correo' => ['nullable', 'email', 'max:150'],
            'banco_link_cobro' => ['nullable', 'url', 'max:500'],
            'porcentaje_ella' => ['required', 'integer', 'min:0', 'max:100'],
            'inversion_inicial' => ['required', 'integer', 'min:0'],
            'monto_reserva_defecto' => ['sometimes', 'integer', 'min:0'],
            'whatsapp_contacto' => ['nullable', 'string', 'max:30'],
        ]);

        $porcentajeElla = (int) $validated['porcentaje_ella'];
        $porcentajePapa = 100 - $porcentajeElla;

        $config = Configuracion::actual();
        $config->update([
            'banco_nombre' => $validated['banco_nombre'],
            'banco_titular' => $validated['banco_titular'] ?? null,
            'banco_rut' => $validated['banco_rut'] ?? null,
            'banco_tipo_cuenta' => $validated['banco_tipo_cuenta'],
            'banco_numero_cuenta' => $validated['banco_numero_cuenta'] ?? null,
            'banco_correo' => $validated['banco_correo'] ?? null,
            'banco_link_cobro' => $validated['banco_link_cobro'] ?? null,
            'porcentaje_ella' => $porcentajeElla,
            'porcentaje_papa' => $porcentajePapa,
            'inversion_inicial' => (int) $validated['inversion_inicial'],
            'monto_reserva_defecto' => array_key_exists('monto_reserva_defecto', $validated)
                ? (int) $validated['monto_reserva_defecto']
                : ($config->monto_reserva_defecto ?? 10000),
            'whatsapp_contacto' => $validated['whatsapp_contacto'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Configuración guardada correctamente.',
            'configuracion' => $config->fresh(),
        ]);
    }
}
