<?php

namespace App\Http\Controllers;

use App\Models\Arriendo;
use App\Models\Configuracion;
use App\Models\Gasto;
use App\Models\Juego;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AppController extends Controller
{
    public function index(Request $request): View
    {
        $mes = $request->input('mes', (string) now()->month);
        $anio = (int) $request->input('anio', now()->year);

        return view('app', [
            'initialData' => $this->buildDashboardData($mes, $anio),
        ]);
    }

    public function resumen(Request $request): JsonResponse
    {
        $mes = (string) $request->input('mes', (string) now()->month);
        $anio = (int) $request->input('anio', now()->year);

        return response()->json($this->buildDashboardData($mes, $anio));
    }

    public function exportarCsv(Request $request): StreamedResponse
    {
        $mes = (string) $request->input('mes', (string) now()->month);
        $anio = (int) $request->input('anio', now()->year);

        if ($anio < 2020 || $anio > 2100) {
            $anio = now()->year;
        }

        if ($mes === 'all') {
            $inicio = Carbon::create($anio, 1, 1)->startOfDay();
            $fin = Carbon::create($anio, 12, 31)->endOfDay();
            $sufijo = "anio_{$anio}";
        } else {
            $mesNum = max(1, min(12, (int) $mes));
            $inicio = Carbon::create($anio, $mesNum, 1)->startOfMonth();
            $fin = Carbon::create($anio, $mesNum, 1)->endOfMonth();
            $sufijo = sprintf('%04d_%02d', $anio, $mesNum);
        }

        $arriendos = Arriendo::query()
            ->whereBetween('fecha_evento', [$inicio->toDateString(), $fin->toDateString()])
            ->orderBy('fecha_evento')
            ->orderBy('hora_inicio')
            ->get();

        $filename = "arriendos_{$sufijo}.csv";

        return response()->streamDownload(function () use ($arriendos) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 para compatibilidad directa con Excel en Windows/Mac
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Fecha Evento',
                'Hora',
                'Cliente',
                'Teléfono',
                'Dirección',
                'Equipo',
                'Precio Total (CLP)',
                'Abono 50%',
                'Abono Pagado',
                'Método Abono',
                'Saldo 50%',
                'Saldo Pagado',
                'Método Saldo',
                'Estado',
                'Notas',
            ], ';');

            foreach ($arriendos as $a) {
                fputcsv($handle, [
                    $a->id,
                    $a->fecha_evento?->format('d/m/Y'),
                    $a->hora_inicio,
                    $a->cliente_nombre,
                    $a->cliente_telefono,
                    $a->direccion,
                    $a->equipo ?? 'pack',
                    $a->precio_total,
                    $a->monto_abono,
                    $a->abono_pagado ? 'Sí' : 'No',
                    $a->metodo_pago_abono ?? '',
                    $a->monto_saldo,
                    $a->saldo_pagado ? 'Sí' : 'No',
                    $a->metodo_pago_saldo ?? '',
                    $a->estado,
                    $a->notas ?? '',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildDashboardData(string $mes, int $anio): array
    {
        if ($anio < 2020 || $anio > 2100) {
            $anio = now()->year;
        }

        if ($mes === 'all') {
            $inicio = Carbon::create($anio, 1, 1)->startOfDay();
            $fin = Carbon::create($anio, 12, 31)->endOfDay();
        } else {
            $mesNum = max(1, min(12, (int) $mes));
            $mes = (string) $mesNum;
            $inicio = Carbon::create($anio, $mesNum, 1)->startOfMonth();
            $fin = Carbon::create($anio, $mesNum, 1)->endOfMonth();
        }

        $inicioStr = $inicio->toDateString();
        $finStr = $fin->toDateString();
        $config = Configuracion::actual();

        $arriendosPeriodo = Arriendo::query()
            ->whereBetween('fecha_evento', [$inicioStr, $finStr])
            ->orderBy('fecha_evento')
            ->orderBy('hora_inicio')
            ->get();

        $gastosPeriodo = Gasto::query()
            ->whereBetween('fecha', [$inicioStr, $finStr])
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        $hoyStr = now()->toDateString();
        $proximosArriendos = Arriendo::query()
            ->where(function ($query) use ($hoyStr) {
                $query->where('fecha_evento', '>=', $hoyStr)
                    ->orWhere('estado', '!=', 'pagado');
            })
            ->orderBy('fecha_evento')
            ->orderBy('hora_inicio')
            ->get();

        $dineroRecibido = 0;
        $porCobrar = 0;
        $desgloseMetodos = [
            'bancochile' => 0,
            'mercadopago' => 0,
            'efectivo' => 0,
        ];

        foreach ($arriendosPeriodo as $arriendo) {
            $dineroRecibido += $arriendo->dinero_recibido;
            $porCobrar += $arriendo->por_cobrar;

            if ($arriendo->abono_pagado) {
                $metodo = $arriendo->metodo_pago_abono === 'transferencia'
                    ? 'bancochile'
                    : ($arriendo->metodo_pago_abono ?? 'bancochile');
                if (isset($desgloseMetodos[$metodo])) {
                    $desgloseMetodos[$metodo] += $arriendo->monto_abono;
                }
            }
            if ($arriendo->saldo_pagado) {
                $metodo = $arriendo->metodo_pago_saldo === 'transferencia'
                    ? 'bancochile'
                    : ($arriendo->metodo_pago_saldo ?? 'bancochile');
                if (isset($desgloseMetodos[$metodo])) {
                    $desgloseMetodos[$metodo] += $arriendo->monto_saldo;
                }
            }
        }

        $totalGastos = (int) $gastosPeriodo->sum('monto');
        $gastosBencina = (int) $gastosPeriodo->where('categoria', 'bencina')->sum('monto');
        $gastosOperacion = $totalGastos - $gastosBencina;
        $gananciaLimpia = $dineroRecibido - $totalGastos;
        $parteMia = (int) round($gananciaLimpia * ($config->porcentaje_ella / 100));
        $partePapa = $gananciaLimpia - $parteMia;

        $recibidoHistorico = 0;
        foreach (Arriendo::query()->where(function ($query) {
            $query->where('abono_pagado', true)->orWhere('saldo_pagado', true);
        })->get() as $arriendo) {
            $recibidoHistorico += $arriendo->dinero_recibido;
        }
        $gastosHistorico = (int) Gasto::query()->sum('monto');
        $gananciaHistorica = $recibidoHistorico - $gastosHistorico;
        $recuperadoElla = max(0, (int) round($gananciaHistorica * ($config->porcentaje_ella / 100)));
        $metaInversion = (int) $config->inversion_inicial;
        $faltanteInversion = max(0, $metaInversion - $recuperadoElla);
        $progresoInversion = $metaInversion > 0
            ? min(100, round(($recuperadoElla / $metaInversion) * 100, 1))
            : 100;

        return [
            'mercadopago_configurado' => !empty(config('services.mercadopago.token')),
            'url_calendario_publico' => url('/disponibilidad'),
            'configuracion' => $config,
            'filtro' => ['mes' => $mes, 'anio' => $anio],
            'resumen' => [
                'dinero_recibido' => $dineroRecibido,
                'por_cobrar' => $porCobrar,
                'total_gastos' => $totalGastos,
                'gastos_bencina' => $gastosBencina,
                'gastos_operacion' => $gastosOperacion,
                'ganancia_limpia' => $gananciaLimpia,
                'parte_mia' => $parteMia,
                'parte_papa' => $partePapa,
                'porcentaje_ella' => $config->porcentaje_ella,
                'porcentaje_papa' => $config->porcentaje_papa,
                'cantidad_arriendos' => $arriendosPeriodo->count(),
                'desglose_metodos' => $desgloseMetodos,
                'inversion' => [
                    'meta' => $metaInversion,
                    'recuperado' => $recuperadoElla,
                    'faltante' => $faltanteInversion,
                    'progreso' => $progresoInversion,
                ],
            ],
            'proximos_arriendos' => $proximosArriendos
                ->map(fn (Arriendo $arriendo) => $this->formatArriendo($arriendo))->values(),
            'arriendos_periodo' => $arriendosPeriodo
                ->map(fn (Arriendo $arriendo) => $this->formatArriendo($arriendo))->values(),
            'gastos_periodo' => $gastosPeriodo->map(fn (Gasto $gasto) => [
                'id' => $gasto->id,
                'categoria' => $gasto->categoria,
                'monto' => $gasto->monto,
                'fecha' => $gasto->fecha?->format('Y-m-d'),
                'descripcion' => $gasto->descripcion,
            ])->values(),
            'juegos' => Juego::query()
                ->orderByDesc('activo')
                ->orderBy('nombre')
                ->get()
                ->map(fn (Juego $j) => [
                    'id' => $j->id,
                    'nombre' => $j->nombre,
                    'tipo_equipo' => $j->tipo_equipo,
                    'precio_base' => $j->precio_base,
                    'activo' => $j->activo,
                ])->values(),
        ];
    }

    private function formatArriendo(Arriendo $arriendo): array
    {
        return [
            'id' => $arriendo->id,
            'cliente_nombre' => $arriendo->cliente_nombre,
            'cliente_telefono' => $arriendo->cliente_telefono,
            'fecha_evento' => $arriendo->fecha_evento?->format('Y-m-d'),
            'hora_inicio' => $arriendo->hora_inicio,
            'direccion' => $arriendo->direccion,
            'equipo' => $arriendo->equipo ?? 'pack',
            'precio_total' => $arriendo->precio_total,
            'monto_abono' => $arriendo->monto_abono,
            'monto_saldo' => $arriendo->monto_saldo,
            'abono_pagado' => $arriendo->abono_pagado,
            'saldo_pagado' => $arriendo->saldo_pagado,
            'metodo_pago_abono' => $arriendo->metodo_pago_abono,
            'metodo_pago_saldo' => $arriendo->metodo_pago_saldo,
            'mp_preference_abono_id' => $arriendo->mp_preference_abono_id,
            'mp_preference_saldo_id' => $arriendo->mp_preference_saldo_id,
            'mp_init_point_abono' => $arriendo->mp_init_point_abono,
            'mp_init_point_saldo' => $arriendo->mp_init_point_saldo,
            'mp_payment_abono_id' => $arriendo->mp_payment_abono_id,
            'mp_payment_saldo_id' => $arriendo->mp_payment_saldo_id,
            'estado' => $arriendo->estado,
            'notas' => $arriendo->notas,
            'dinero_recibido' => $arriendo->dinero_recibido,
            'por_cobrar' => $arriendo->por_cobrar,
        ];
    }
}