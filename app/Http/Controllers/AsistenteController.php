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
            .'Cada arriendo tiene un monto específico de reserva/abono (monto_abono) y un saldo restante a pagar el día del evento (monto_saldo); menciona siempre esos montos exactos sin asumir un 50%. '
            ."Si te piden redactar mensajes para clientes por WhatsApp, incluye el monto de reserva específico, el saldo restante del evento y los datos de transferencia si están disponibles.\n\n"
            ."DATOS ACTUALES DEL NEGOCIO:\n".$this->obtenerContextoNegocio();

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent';

        $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
            ->timeout(20)
            ->post(
                $url,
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
                        'maxOutputTokens' => 2048,
                        'thinkingConfig' => [
                            'thinkingBudget' => 0,
                        ],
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

        if (Schema::hasTable('juegos')) {
            $juegos = DB::table('juegos')->orderByDesc('activo')->orderBy('nombre')->get();
            $lineas[] = 'Catálogo de juegos/inflables: '.$juegos->toJson(JSON_UNESCAPED_UNICODE);
        }

        if (Schema::hasTable('arriendos')) {
            $hoy = now()->toDateString();
            $proximos = DB::table('arriendos')
                ->where('fecha_evento', '>=', $hoy)
                ->orderBy('fecha_evento')
                ->orderBy('hora_inicio')
                ->limit(30)
                ->get();
            $lineas[] = 'Arriendos próximos: '.$proximos->toJson(JSON_UNESCAPED_UNICODE);

            $recientes = DB::table('arriendos')
                ->orderByDesc('fecha_evento')
                ->limit(20)
                ->get();
            $lineas[] = 'Arriendos recientes: '.$recientes->toJson(JSON_UNESCAPED_UNICODE);
        }

        if (Schema::hasTable('gastos')) {
            $gastos = DB::table('gastos')
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->limit(30)
                ->get();
            $lineas[] = 'Gastos recientes: '.$gastos->toJson(JSON_UNESCAPED_UNICODE);
        }

        if (Schema::hasTable('configuracions')) {
            $configuracion = DB::table('configuracions')->first();
            if ($configuracion) {
                $lineas[] = 'Datos bancarios, reparto y configuración: '
                    .json_encode($configuracion, JSON_UNESCAPED_UNICODE);
            }
        }

        return implode("\n", $lineas);
    }
}
