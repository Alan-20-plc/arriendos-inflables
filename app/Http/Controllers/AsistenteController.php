<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AsistenteController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'max:1000'],
        ]);
        $mensaje = trim($validated['mensaje']);

        if (
            $mensaje === ''
            || preg_match('//u', $mensaje) !== 1
            || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $mensaje) === 1
        ) {
            return response()->json([
                'reply' => 'Escribe una consulta válida.',
            ], 422);
        }

        $apiKey = trim((string) (config('services.gemini.key') ?: env('GEMINI_API_KEY')));
        $mensajeError = 'No pude procesar tu consulta en este momento, intenta de nuevo en unos segundos.';

        if (! $apiKey) {
            Log::error('Gemini API key is not configured.');

            return response()->json(['reply' => $mensajeError], 500);
        }

        $instruccionSistema = "Eres el asistente virtual de 'Arriendos Inflables', un negocio de arriendo de juegos inflables en Chile administrado por Dayan. "
            .'Responde siempre en español chileno, de forma breve, clara y práctica para leer desde un iPhone. '
            .'Usa los datos actuales del negocio para responder preguntas sobre juegos, arriendos y reservas. '
            .'Cada arriendo tiene un monto específico de reserva/abono (monto_abono) y un saldo restante a pagar el día del evento (monto_saldo); menciona siempre esos montos exactos sin asumir un 50%. '
            ."Si te piden redactar mensajes para clientes por WhatsApp, incluye el monto de reserva específico, el saldo restante del evento y los datos de transferencia si están disponibles.\n\n"
            ."DATOS ACTUALES DEL NEGOCIO:\n".$this->obtenerContextoNegocio();

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent';

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $instruccionSistema]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $mensaje]],
                ],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 2048,
                'temperature' => 0.7,
            ],
        ];

        try {
            $sendRequest = fn () => Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->timeout(20)
                ->post($url, $payload);

            $response = $sendRequest();

            if (in_array($response->status(), [429, 503], true)) {
                sleep(1);
                $response = $sendRequest();
            }
        } catch (ConnectionException $exception) {
            Log::error('Gemini connection failed.', [
                'exception' => $exception,
            ]);

            return response()->json(['reply' => $mensajeError], 502);
        }

        if ($response->failed()) {
            Log::error('Gemini returned an HTTP error.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json(['reply' => $mensajeError], 502);
        }

        $texto = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($texto) || trim($texto) === '') {
            Log::error('Gemini returned an invalid response.', [
                'body' => $response->body(),
            ]);

            return response()->json(['reply' => $mensajeError], 502);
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
