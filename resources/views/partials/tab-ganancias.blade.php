<section x-show="tab === 'ganancias'" x-transition.opacity.duration.150ms x-cloak class="space-y-4 lg:grid lg:grid-cols-2 lg:gap-6 lg:space-y-0 lg:items-start">
    <div class="space-y-4">
    <!-- Filtro Mes y Año -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
        <h2 class="text-sm font-semibold text-[#111827]">Período de cálculo</h2>
        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1">
                <label class="block text-xs font-medium text-[#6B7280]">Mes</label>
                <select
                    x-model="filtro.mes"
                    @change="cargarResumen()"
                    class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-semibold text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
                    <option value="all">Todo el año</option>
                    <option value="1">Enero</option>
                    <option value="2">Febrero</option>
                    <option value="3">Marzo</option>
                    <option value="4">Abril</option>
                    <option value="5">Mayo</option>
                    <option value="6">Junio</option>
                    <option value="7">Julio</option>
                    <option value="8">Agosto</option>
                    <option value="9">Septiembre</option>
                    <option value="10">Octubre</option>
                    <option value="11">Noviembre</option>
                    <option value="12">Diciembre</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-xs font-medium text-[#6B7280]">Año</label>
                <select
                    x-model.number="filtro.anio"
                    @change="cargarResumen()"
                    class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-semibold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Boleta Paso a Paso -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
        <div class="flex items-center justify-between border-b border-rose-100 pb-2.5">
            <h3 class="text-sm font-semibold text-[#111827]">Balance financiero</h3>
            <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg" x-text="etiquetaPeriodo()"></span>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-[#111827]">Total recibido real</p>
                    <p class="text-[11px] text-[#6B7280]">Abonos y saldos confirmados</p>
                </div>
                <span class="text-base font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.dinero_recibido)"></span>
            </div>

            <div class="flex items-center justify-between pt-2.5 border-t border-rose-100">
                <div>
                    <p class="font-semibold text-[#111827]">Gastos del período</p>
                    <p class="text-[11px] text-[#6B7280] tabular-nums"
                       x-text="'Bencina: ' + formatoCLP(resumen.gastos_bencina) + ' · Operación: ' + formatoCLP(resumen.gastos_operacion)"></p>
                </div>
                <span class="text-base font-bold text-[#111827] tabular-nums" x-text="'-' + formatoCLP(resumen.total_gastos)"></span>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-rose-200 bg-[#FFF5F8] -mx-1 px-3 py-3 rounded-xl">
                <div>
                    <p class="font-bold text-[#111827]">Ganancia limpia</p>
                    <p class="text-[11px] text-[#6B7280]">Total recibido menos gastos</p>
                </div>
                <span class="text-xl font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.ganancia_limpia)"></span>
            </div>
        </div>
    </div>

    <!-- Reparto Dinámico -->
    <div class="grid grid-cols-2 gap-3">
        <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 text-center space-y-1">
            <p class="text-xs font-semibold text-[#6B7280]" x-text="'Tu parte (' + resumen.porcentaje_ella + '%)'"></p>
            <p class="text-2xl font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.parte_mia)"></p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 text-center space-y-1">
            <p class="text-xs font-semibold text-[#6B7280]" x-text="'Parte de tu papá (' + resumen.porcentaje_papa + '%)'"></p>
            <p class="text-2xl font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.parte_papa)"></p>
        </div>
    </div>
    </div>

    <div class="space-y-4">
    <!-- Desglose por Método de Pago -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-2.5">
        <h3 class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider">Ingresos por método de pago</h3>
        <div class="space-y-2 text-xs">
            <div class="flex items-center justify-between py-1">
                <span class="font-medium text-[#111827]">Banco de Chile ($0 comisión)</span>
                <span class="font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.desglose_metodos.bancochile)"></span>
            </div>
            <div class="flex items-center justify-between py-1 border-t border-rose-50">
                <span class="font-medium text-[#111827]">Mercado Pago</span>
                <span class="font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.desglose_metodos.mercadopago)"></span>
            </div>
            <div class="flex items-center justify-between py-1 border-t border-rose-50">
                <span class="font-medium text-[#111827]">Efectivo</span>
                <span class="font-bold text-[#059669] tabular-nums" x-text="formatoCLP(resumen.desglose_metodos.efectivo)"></span>
            </div>
        </div>
    </div>

    <!-- Recuperación de Inversión -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-[#111827]">Recuperación de inversión</h3>
                <p class="text-[11px] text-[#6B7280]" x-text="'Meta inicial: ' + formatoCLP(resumen.inversion.meta)"></p>
            </div>
            <span class="text-xs font-bold text-rose-600 tabular-nums" x-text="resumen.inversion.progreso + '%'"></span>
        </div>

        <div class="w-full h-2.5 bg-rose-100 rounded-full overflow-hidden">
            <div class="h-full bg-rose-600 rounded-full transition-all duration-300"
                 :style="'width: ' + resumen.inversion.progreso + '%'"></div>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs pt-0.5">
            <div class="bg-[#FFF5F8] rounded-xl p-2.5 border border-rose-100">
                <p class="text-[11px] text-[#6B7280]">Recuperado histórico</p>
                <p class="text-sm font-bold text-[#059669] tabular-nums mt-0.5" x-text="formatoCLP(resumen.inversion.recuperado)"></p>
            </div>
            <div class="bg-[#FFF5F8] rounded-xl p-2.5 border border-rose-100">
                <p class="text-[11px] text-[#6B7280]">Falta por recuperar</p>
                <p class="text-sm font-bold text-[#111827] tabular-nums mt-0.5" x-text="formatoCLP(resumen.inversion.faltante)"></p>
            </div>
        </div>
    </div>

    <!-- Saldo Por Cobrar -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 flex items-center justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-[#111827]">Por cobrar en el período</p>
            <p class="text-xs text-[#6B7280]">Saldos pendientes de eventos agendados.</p>
        </div>
        <p class="text-lg font-bold text-[#111827] tabular-nums shrink-0" x-text="formatoCLP(resumen.por_cobrar)"></p>
    </div>
    </div>
</section>
