@extends('layouts.app')

@section('content')
<div
    x-data="{
        dias: @js($dias),
        whatsappNumero: @js($whatsappNumero),
        diaSeleccionado: null,
        seleccionar(dia) {
            this.diaSeleccionado = dia;
        },
        urlWhatsapp() {
            if (!this.diaSeleccionado) return '#';
            const mensaje = `Hola, vi en el calendario que tienen disponibilidad para el día ${this.diaSeleccionado.fecha_formato}. Quisiera consultar valores.`;
            const base = this.whatsappNumero ? `https://wa.me/${this.whatsappNumero}` : 'https://wa.me/';
            return `${base}?text=${encodeURIComponent(mensaje)}`;
        }
    }"
    class="max-w-md mx-auto min-h-screen bg-[#FAF7F8] border-x border-rose-100 flex flex-col"
>
    <header class="safe-top bg-white border-b border-rose-100 px-4 pb-3.5">
        <h1 class="text-base font-bold text-[#111827] tracking-tight">Disponibilidad de Arriendos</h1>
        <p class="text-xs text-[#6B7280] mt-0.5">Juego Inflable y Trampolín · Consulta fechas libres</p>
    </header>

    <main class="flex-1 px-4 py-4 space-y-4">
        <!-- Navegación de Mes -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-3.5 flex items-center justify-between">
            <a
                href="{{ route('disponibilidad.index', ['mes' => $prevMes, 'anio' => $prevAnio]) }}"
                class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#FAF7F8] hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-[#111827] flex items-center gap-1 transition"
            >
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                <span>Mes anterior</span>
            </a>

            <h2 class="text-sm font-bold text-[#111827]">{{ $nombreMes }} {{ $anio }}</h2>

            <a
                href="{{ route('disponibilidad.index', ['mes' => $nextMes, 'anio' => $nextAnio]) }}"
                class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#FAF7F8] hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-[#111827] flex items-center gap-1 transition"
            >
                <span>Mes siguiente</span>
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        </div>

        <!-- Leyenda -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] px-3.5 py-2.5 flex items-center justify-between text-[11px] font-medium text-[#6B7280]">
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span>
                <span>Disponible</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <span>Parcial</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                <span>Ocupado</span>
            </div>
        </div>

        <!-- Grilla del Calendario -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-3.5 space-y-2">
            <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-[#6B7280] pb-1">
                <span>Lun</span>
                <span>Mar</span>
                <span>Mié</span>
                <span>Jue</span>
                <span>Vie</span>
                <span>Sáb</span>
                <span>Dom</span>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                @for ($i = 1; $i < $primerDiaSemana; $i++)
                    <div class="aspect-square"></div>
                @endfor

                <template x-for="dia in dias" :key="dia.fecha">
                    <button
                        type="button"
                        @click="seleccionar(dia)"
                        class="aspect-square rounded-xl border flex flex-col items-center justify-center gap-1 transition relative"
                        :class="{
                            'bg-emerald-50/70 border-emerald-200 text-[#111827] hover:bg-emerald-100/70': dia.estado === 'disponible',
                            'bg-amber-50/80 border-amber-200 text-[#111827] hover:bg-amber-100/80': dia.estado === 'parcial',
                            'bg-rose-50/80 border-rose-200 text-[#6B7280]': dia.estado === 'ocupado',
                            'ring-2 ring-rose-600 ring-offset-1': diaSeleccionado && diaSeleccionado.fecha === dia.fecha
                        }"
                    >
                        <span class="text-xs font-bold tabular-nums" x-text="dia.dia"></span>
                        <span
                            class="w-1.5 h-1.5 rounded-full"
                            :class="{
                                'bg-[#059669]': dia.estado === 'disponible',
                                'bg-amber-500': dia.estado === 'parcial',
                                'bg-rose-400': dia.estado === 'ocupado'
                            }"
                        ></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Detalle del día seleccionado -->
        <template x-if="diaSeleccionado">
            <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-medium text-[#6B7280]">Fecha seleccionada</p>
                        <p class="text-base font-bold text-[#111827] tabular-nums" x-text="diaSeleccionado.fecha_formato"></p>
                    </div>
                    <span
                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold border"
                        :class="{
                            'bg-emerald-50 text-[#059669] border-emerald-200': diaSeleccionado.estado === 'disponible',
                            'bg-amber-50 text-amber-800 border-amber-200': diaSeleccionado.estado === 'parcial',
                            'bg-rose-50 text-rose-700 border-rose-200': diaSeleccionado.estado === 'ocupado'
                        }"
                        x-text="diaSeleccionado.estado === 'disponible' ? 'Disponible' : (diaSeleccionado.estado === 'parcial' ? 'Parcialmente disponible' : 'Ocupado')"
                    ></span>
                </div>

                <p class="text-xs text-[#6B7280]" x-text="diaSeleccionado.disponible_texto"></p>

                <template x-if="diaSeleccionado.estado !== 'ocupado'">
                    <a
                        :href="urlWhatsapp()"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-xs flex items-center justify-center gap-2 transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        <span>Consultar disponibilidad por WhatsApp</span>
                    </a>
                </template>
            </div>
        </template>
    </main>
</div>
@endsection
