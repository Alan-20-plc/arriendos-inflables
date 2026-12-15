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
        $request->validate([
            'mensaje' => 'required|string|max:1000',
        ]);

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json(['reply' => 'Falta configurar GEMINI_API_KEY en el servidor.'], 500);
        }

        $contexto = $this->obtenerContextoNegocio();

        $instruccionSistema = "Eres el asistente virtual de 'Arriendos Inflables', un negocio de arriendo de juegos inflables en Chile administrado por Dayan. "
            . "Responde siempre en español chileno, de forma breve, clara y práctica para leer desde un iPhone. "
            . "Si te piden redactar mensajes para clientes por WhatsApp, incluye los datos de transferencia si están disponibles.\n\n"
            . "DATOS ACTUALES DEL NEGOCIO:\n" . $contexto;

        $response = Http::timeout(20)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
            [
                'systemInstruction' => [
                    'parts' => [['text' => $instruccionSistema]]
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $request->input('mensaje')]]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.5,
                    'maxOutputTokens' => 600,
                ]
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'reply' => 'No pude conectar con Gemini en este momento. Intenta de nuevo en unos segundos.'
            ], 502);
        }

        $texto = $response->json('candidates.0.content.parts.0.text')
            ?? 'No recibí una respuesta válida del asistente.';

        return response()->json(['reply' => $texto]);
    }

    private function obtenerContextoNegocio(): string
    {
        $lineas = ["Fecha actual: " . now()->format('d/m/Y H:i')];

        foreach (['inflables', 'juegos', 'productos'] as $tabla) {
            if (Schema::hasTable($tabla)) {
                $items = DB::table($tabla)->limit(30)->get();
                $lineas[] = "Inventario ({$tabla}): " . $items->toJson(JSON_UNESCAPED_UNICODE);
                break;
            }
        }

        foreach (['arriendos', 'reservas'] as $tabla) {
            if (Schema::hasTable($tabla)) {
                $arriendos = DB::table($tabla)->orderByDesc('id')->limit(30)->get();
                $lineas[] = "Últimos arriendos ({$tabla}): " . $arriendos->toJson(JSON_UNESCAPED_UNICODE);
                break;
            }
        }

        foreach (['configuraciones', 'settings', 'empresa'] as $tabla) {
            if (Schema::hasTable($tabla)) {
                $config = DB::table($tabla)->first();
                if ($config) {
                    $lineas[] = "Datos del negocio y transferencia: " . json_encode($config, JSON_UNESCAPED_UNICODE);
                }
                break;
            }
        }

        return implode("\n", $lineas);
    }
}