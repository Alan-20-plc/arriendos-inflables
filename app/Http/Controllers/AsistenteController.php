<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class AsistenteController extends Controller
{
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'max:1000'],
        ]);

        $apiKey = trim((string) (config('services.gemini.key') ?: env('GEMINI_API_KEY')));
        if (! $apiKey) {
            return response()->json([
                'reply' => 'Falta configurar GEMINI_API_KEY en el servidor.',
            ], 500);
        }

        $instruccionSistema = "Eres el asistente virtual de 'Arriendos Inflables', un negocio de arriendo de juegos inflables en Chile administrado por Dayan. "
            .'Responde siempre en español chileno, de forma breve, clara y práctica para leer desde un iPhone. '
            .'Usa los datos actuales del negocio para responder preguntas sobre juegos, arriendos y reservas. '
            ."Si te piden redactar mensajes para clientes por WhatsApp, incluye los datos de transferencia si están disponibles.\n\n"
            ."DATOS ACTUALES DEL NEGOCIO:\n".$this->obtenerContextoNegocio();

        $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
        if (str_starts_with($apiKey, 'AQ.')) {
            $endpoint = 'https://aiplatform.googleapis.com/v1/publishers/google/models/gemini-2.5-flash:generateContent';
        } elseif (str_starts_with($apiKey, 'AIza')) {
            $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
        }

        $response = Http::timeout(20)->post(
            "{$endpoint}?key={$apiKey}",
            [
                'systemInstruction' => [
                    'parts' => [['text' => $instruccionSistema]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $validated['mensaje']]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.5,
                    'maxOutputTokens' => 600,
                ],
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'reply' => 'Error Gemini ('.$response->status().'): '
                    .($response->json('error.message') ?? 'Sin detalle'),
            ], 502);
        }

        $texto = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($texto) || trim($texto) === '') {
            return response()->json([
                'reply' => 'Gemini no devolvió una respuesta válida. Intenta de nuevo.',
            ], 502);
        }

        return response()->json(['reply' => $texto]);
    }

    private function obtenerContextoNegocio(): string
    {
        $lineas = ['Fecha actual: '.now()->format('d/m/Y H:i')];
        $tablasInventarioEncontradas = false;

        foreach (['inflables', 'juegos', 'productos'] as $tabla) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            $items = DB::table($tabla)->limit(30)->get();
            $lineas[] = "Inventario ({$tabla}): ".$items->toJson(JSON_UNESCAPED_UNICODE);
            $tablasInventarioEncontradas = true;
        }

        $tablaArriendos = null;
        foreach (['arriendos', 'reservas'] as $tabla) {
            if (Schema::hasTable($tabla)) {
                $tablaArriendos = $tabla;
                break;
            }
        }

        if ($tablaArriendos !== null) {
            $arriendos = DB::table($tablaArriendos)->orderByDesc('id')->limit(30)->get();
            $lineas[] = "Últimos arriendos ({$tablaArriendos}): "
                .$arriendos->toJson(JSON_UNESCAPED_UNICODE);

            if (! $tablasInventarioEncontradas && $tablaArriendos === 'arriendos') {
                $equipos = $arriendos->pluck('equipo')->filter()->unique()->values();
                if ($equipos->isNotEmpty()) {
                    $lineas[] = 'Tipos de juego registrados en los arriendos: '
                        .$equipos->toJson(JSON_UNESCAPED_UNICODE);
                }
            }
        }

        foreach (['configuracions', 'configuracion', 'configuraciones', 'settings', 'empresa'] as $tabla) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            $configuracion = DB::table($tabla)->first();
            if ($configuracion) {
                $lineas[] = 'Datos del negocio y transferencia: '
                    .json_encode($configuracion, JSON_UNESCAPED_UNICODE);
            }
            break;
        }

        return implode("\n", $lineas);
    }
}
