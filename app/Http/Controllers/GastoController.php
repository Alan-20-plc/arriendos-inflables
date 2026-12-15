<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'categoria' => ['required', 'in:bencina,limpieza,mantenimiento,otro'],
            'monto' => ['required', 'integer', 'min:100'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $gasto = Gasto::create([
            'categoria' => $validated['categoria'],
            'monto' => (int) $validated['monto'],
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Gasto registrado correctamente.',
            'gasto' => $gasto,
        ], 201);
    }

    public function update(Request $request, Gasto $gasto): JsonResponse
    {
        $validated = $request->validate([
            'categoria' => ['required', 'in:bencina,limpieza,mantenimiento,otro'],
            'monto' => ['required', 'integer', 'min:100'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $gasto->update([
            'categoria' => $validated['categoria'],
            'monto' => (int) $validated['monto'],
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Gasto actualizado correctamente.',
            'gasto' => $gasto,
        ]);
    }

    public function destroy(Gasto $gasto): JsonResponse
    {
        $gasto->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Gasto eliminado.',
        ]);
    }
}
