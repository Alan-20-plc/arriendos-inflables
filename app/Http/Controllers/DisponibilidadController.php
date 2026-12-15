<?php

namespace App\Http\Controllers;

use App\Models\Arriendo;
use App\Models\Configuracion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisponibilidadController extends Controller
{
    public function index(Request $request): View
    {
        $mes = (int) $request->input('mes', now()->month);
        $anio = (int) $request->input('anio', now()->year);

        if ($mes < 1 || $mes > 12) {
            $mes = now()->month;
        }
        if ($anio < 2020 || $anio > 2100) {
            $anio = now()->year;
        }

        $inicioMes = Carbon::create($anio, $mes, 1)->startOfMonth();
        $finMes = $inicioMes->copy()->endOfMonth();

        $arriendos = Arriendo::query()
            ->select(['fecha_evento', 'equipo'])
            ->whereBetween('fecha_evento', [$inicioMes->toDateString(), $finMes->toDateString()])
            ->get()
            ->groupBy(fn (Arriendo $a) => $a->fecha_evento->format('Y-m-d'));

        $dias = [];
        $cursor = $inicioMes->copy();
        while ($cursor->lte($finMes)) {
            $fechaStr = $cursor->toDateString();
            $reservas = $arriendos->get($fechaStr, collect());
            $equipos = $reservas->pluck('equipo')->map(fn ($e) => $e ?: 'pack')->all();

            $tienePack = in_array('pack', $equipos, true);
            $tieneInflable = in_array('inflable', $equipos, true);
            $tieneTrampolin = in_array('trampolin', $equipos, true);

            if ($tienePack || ($tieneInflable && $tieneTrampolin)) {
                $estado = 'ocupado';
                $disponibleTexto = 'Fecha reservada por completo';
            } elseif ($tieneInflable) {
                $estado = 'parcial';
                $disponibleTexto = 'Disponible: Solo Trampolín';
            } elseif ($tieneTrampolin) {
                $estado = 'parcial';
                $disponibleTexto = 'Disponible: Solo Juego Inflable';
            } else {
                $estado = 'disponible';
                $disponibleTexto = 'Disponible: Pack Completo, Inflable o Trampolín';
            }

            $dias[] = [
                'fecha' => $fechaStr,
                'fecha_formato' => $cursor->format('d/m/Y'),
                'dia' => $cursor->day,
                'estado' => $estado,
                'disponible_texto' => $disponibleTexto,
            ];

            $cursor->addDay();
        }

        $mesAnterior = $inicioMes->copy()->subMonth();
        $mesSiguiente = $inicioMes->copy()->addMonth();

        $mesesNombres = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        $config = Configuracion::actual();
        $whatsappLimpio = preg_replace('/\D+/', '', (string) ($config->whatsapp_contacto ?? ''));

        return view('disponibilidad', [
            'mes' => $mes,
            'anio' => $anio,
            'nombreMes' => $mesesNombres[$mes],
            'primerDiaSemana' => $inicioMes->dayOfWeekIso, // 1 (Lun) .. 7 (Dom)
            'dias' => $dias,
            'prevMes' => $mesAnterior->month,
            'prevAnio' => $mesAnterior->year,
            'nextMes' => $mesSiguiente->month,
            'nextAnio' => $mesSiguiente->year,
            'whatsappNumero' => $whatsappLimpio,
        ]);
    }
}
