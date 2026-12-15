<?php

namespace App\Http\Controllers;

use App\Models\Arriendo;
use App\Models\Configuracion;
use App\Models\Gasto;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
            ->where(function ($q) use ($hoyStr) {
                $q->where('fecha_evento', '>=', $hoyStr)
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
                $m = $arriendo->metodo_pago_abono === 'transferencia' ? 'bancochile' : ($arriendo->metodo_pago_abono ?? 'bancochile');
                if (isset($desgloseMetodos[$m])) {
                    $desgloseMetodos[$m] += $arriendo->monto_abono;
                }
            }
            if ($arriendo->saldo_pagado) {
                $m = $arriendo->metodo_pago_saldo === 'transferencia' ? 'bancochile' : ($arriendo->metodo_pago_saldo ?? 'bancochile');
                if (isset($desgloseMetodos[$m])) {
                    $desgloseMetodos[$m] += $arriendo->monto_saldo;
                }
            }
        }

        $totalGastos = (int) $gastosPeriodo->sum('monto');
        $gastosBencina = (int) $gastosPeriodo->where('categoria', 'bencina')->sum('monto');
        $gastosOperacion = $totalGastos - $gastosBencina;

        $gananciaLimpia = $dineroRecibido - $totalGastos;
        $parteMia = (int) round($gananciaLimpia * ($config->porcentaje_ella / 100));
        $partePapa = $gananciaLimpia - $parteMia;

        // Acumulado histórico para meta de recuperación de inversión
        $recibidoHistorico = 0;
        foreach (Arriendo::query()->where(function ($q) {
            $q->where('abono_pagado', true)->orWhere('saldo_pagado', true);
        })->get() as $a) {
            $recibidoHistorico += $a->dinero_recibido;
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
            'filtro' => [
                'mes' => $mes,
                'anio' => $anio,
            ],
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
            'proximos_arriendos' => $proximosArriendos->map(fn (Arriendo $a) => $this->formatArriendo($a))->values(),
            'arriendos_periodo' => $arriendosPeriodo->map(fn (Arriendo $a) => $this->formatArriendo($a))->values(),
            'gastos_periodo' => $gastosPeriodo->map(fn (Gasto $g) => [
                'id' => $g->id,
                'categoria' => $g->categoria,
                'monto' => $g->monto,
                'fecha' => $g->fecha?->format('Y-m-d'),
                'descripcion' => $g->descripcion,
            ])->values(),
        ];
    }

    private function formatArriendo(Arriendo $a): array
    {
        return [
            'id' => $a->id,
            'cliente_nombre' => $a->cliente_nombre,
            'cliente_telefono' => $a->cliente_telefono,
            'fecha_evento' => $a->fecha_evento?->format('Y-m-d'),
            'hora_inicio' => $a->hora_inicio,
            'direccion' => $a->direccion,
            'equipo' => $a->equipo ?? 'pack',
            'precio_total' => $a->precio_total,
            'monto_abono' => $a->monto_abono,
            'monto_saldo' => $a->monto_saldo,
            'abono_pagado' => $a->abono_pagado,
            'saldo_pagado' => $a->saldo_pagado,
            'metodo_pago_abono' => $a->metodo_pago_abono,
            'metodo_pago_saldo' => $a->metodo_pago_saldo,
            'mp_preference_abono_id' => $a->mp_preference_abono_id,
            'mp_preference_saldo_id' => $a->mp_preference_saldo_id,
            'mp_init_point_abono' => $a->mp_init_point_abono,
            'mp_init_point_saldo' => $a->mp_init_point_saldo,
            'mp_payment_abono_id' => $a->mp_payment_abono_id,
            'mp_payment_saldo_id' => $a->mp_payment_saldo_id,
            'estado' => $a->estado,
            'notas' => $a->notas,
            'dinero_recibido' => $a->dinero_recibido,
            'por_cobrar' => $a->por_cobrar,
        ];
    }
}
