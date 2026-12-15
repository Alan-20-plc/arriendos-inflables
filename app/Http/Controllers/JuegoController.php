<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JuegoController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'tipo_equipo' => ['required', 'in:pack,inflable,trampolin'],
            'precio_base' => ['required', 'integer', 'min:1000'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $juego = Juego::create([
            'nombre' => $validated['nombre'],
            'tipo_equipo' => $validated['tipo_equipo'],
            'precio_base' => (int) $validated['precio_base'],
            'activo' => (bool) ($validated['activo'] ?? true),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Juego agregado al catálogo.',
            'juego' => $juego,
        ], 201);
    }

    public function update(Request $request, Juego $juego): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'tipo_equipo' => ['required', 'in:pack,inflable,trampolin'],
            'precio_base' => ['required', 'integer', 'min:1000'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $juego->update([
            'nombre' => $validated['nombre'],
            'tipo_equipo' => $validated['tipo_equipo'],
            'precio_base' => (int) $validated['precio_base'],
            'activo' => array_key_exists('activo', $validated)
                ? (bool) $validated['activo']
                : $juego->activo,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Juego actualizado.',
            'juego' => $juego->fresh(),
        ]);
    }

    public function toggle(Juego $juego): JsonResponse
    {
        $juego->activo = ! $juego->activo;
        $juego->save();

        return response()->json([
            'ok' => true,
            'message' => $juego->activo ? 'Juego activado.' : 'Juego desactivado.',
            'juego' => $juego,
        ]);
    }

    public function destroy(Juego $juego): JsonResponse
    {
        $juego->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Juego eliminado del catálogo.',
        ]);
    }
}
