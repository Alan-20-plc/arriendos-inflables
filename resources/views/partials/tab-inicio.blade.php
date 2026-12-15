<section x-show="tab === 'inicio'" x-transition.opacity.duration.150ms x-cloak class="space-y-4 lg:grid lg:grid-cols-12 lg:gap-6 lg:space-y-0 lg:items-start">
    <!-- Columna Izquierda (Resumen del Período) -->
    <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
    <!-- Resumen del Período -->
    <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#111827]">Resumen · <span class="text-rose-600" x-text="etiquetaPeriodo()"></span></h2>
            <span class="text-xs font-medium text-[#6B7280] tabular-nums" x-text="resumen.cantidad_arriendos + ' arriendos'"></span>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div class="bg-[#FAF7F8] border border-rose-100 rounded-xl p-3">
                <p class="text-[11px] font-medium text-[#6B7280]">Recibido real</p>
                <p class="text-lg font-bold text-[#059669] tabular-nums mt-0.5" x-text="formatoCLP(resumen.dinero_recibido)"></p>
            </div>
            <div class="bg-[#FAF7F8] border border-rose-100 rounded-xl p-3">
                <p class="text-[11px] font-medium text-[#6B7280]">Por cobrar</p>
                <p class="text-lg font-bold text-[#111827] tabular-nums mt-0.5" x-text="formatoCLP(resumen.por_cobrar)"></p>
            </div>
            <div class="bg-[#FAF7F8] border border-rose-100 rounded-xl p-3">
                <p class="text-[11px] font-medium text-[#6B7280]">Gastos</p>
                <p class="text-base font-bold text-[#111827] tabular-nums mt-0.5" x-text="'-' + formatoCLP(resumen.total_gastos)"></p>
            </div>
            <div class="bg-[#FAF7F8] border border-rose-100 rounded-xl p-3">
                <p class="text-[11px] font-medium text-[#6B7280]" x-text="'Tu parte (' + resumen.porcentaje_ella + '%)'"></p>
                <p class="text-base font-bold text-[#059669] tabular-nums mt-0.5" x-text="formatoCLP(resumen.parte_mia)"></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 pt-1">
            <button
                type="button"
                @click="irARegistrar('arriendo')"
                class="min-h-[44px] px-3 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-xs flex items-center justify-center gap-1.5 transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Nuevo arriendo</span>
            </button>
            <button
                type="button"
                @click="irARegistrar('gasto', 'bencina')"
                class="min-h-[44px] px-3 py-2.5 rounded-xl bg-white hover:bg-rose-50 active:scale-[0.99] border border-rose-200 text-[#111827] font-semibold text-xs flex items-center justify-center gap-1.5 transition"
            >
                <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" />
                </svg>
                <span>Registrar gasto</span>
            </button>
        </div>

        <button
            type="button"
            @click="compartirCalendario()"
            class="w-full min-h-[42px] px-3 py-2 rounded-xl bg-[#FAF7F8] hover:bg-rose-50 active:scale-[0.99] border border-rose-200 text-[#111827] font-semibold text-xs flex items-center justify-center gap-2 transition"
        >
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
            </svg>
            <span>Compartir calendario</span>
        </button>
    </div>
    </div>

    <!-- Columna Derecha (Lista de Arriendos) -->
    <div class="lg:col-span-7 space-y-3">
        <div class="flex items-center justify-between px-1">
            <h2 class="text-sm font-semibold text-[#111827]">Agenda de arriendos</h2>
            <span class="text-xs font-medium text-[#6B7280] tabular-nums" x-text="proximosArriendos.length + ' activos'"></span>
        </div>

        <template x-if="proximosArriendos.length === 0">
            <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-8 text-center space-y-2">
                <svg class="w-8 h-8 mx-auto text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <p class="text-sm font-semibold text-[#111827]">No hay arriendos agendados</p>
                <p class="text-xs text-[#6B7280]">Presiona "Nuevo arriendo" para registrar el primer evento.</p>
            </div>
        </template>

        <template x-for="item in proximosArriendos" :key="item.id">
            <article class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3.5">
                <!-- Cabecera -->
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="text-base font-bold text-[#111827] truncate" x-text="item.cliente_nombre"></h3>
                        <p class="text-xs text-[#6B7280] mt-0.5" x-text="item.cliente_telefono"></p>
                    </div>
                    <span
                        class="shrink-0 px-2.5 py-1 rounded-lg text-[11px] font-semibold border"
                        :class="{
                            'bg-amber-50 text-amber-800 border-amber-200': item.estado === 'pendiente',
                            'bg-rose-50 text-rose-700 border-rose-200': item.estado === 'reservado',
                            'bg-emerald-50 text-[#059669] border-emerald-200': item.estado === 'pagado'
                        }"
                        x-text="etiquetaEstado(item.estado)"
                    ></span>
                </div>

                <!-- Etiqueta discreta del equipo -->
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FAF7F8] border border-rose-100 text-[11px] font-semibold text-[#111827]">
                        <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <span x-text="etiquetaEquipo(item.equipo)"></span>
                    </span>
                </div>

                <!-- Fecha y dirección -->
                <div class="bg-[#FAF7F8] rounded-xl p-3 border border-rose-100 space-y-1.5 text-xs text-[#111827]">
                    <div class="flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4 text-[#6B7280] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span class="tabular-nums" x-text="formatoFecha(item.fecha_evento) + ' · ' + item.hora_inicio + ' hrs'"></span>
                    </div>
                    <div class="flex items-start gap-2 text-[#6B7280]">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span x-text="item.direccion"></span>
                    </div>
                    <template x-if="item.notas">
                        <div class="flex items-start gap-2 text-[#6B7280] pt-0.5">
                            <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            <span x-text="item.notas"></span>
                        </div>
                    </template>
                </div>

                <!-- Desglose Total / Reserva / Saldo evento -->
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-[#FAF7F8] rounded-xl p-2.5 border border-rose-100">
                        <p class="text-[11px] font-medium text-[#6B7280]">Total</p>
                        <p class="text-xs font-bold text-[#111827] tabular-nums mt-0.5" x-text="formatoCLP(item.precio_total)"></p>
                    </div>
                    <div class="rounded-xl p-2.5 border"
                         :class="item.abono_pagado ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF7F8] border-rose-100'">
                        <p class="text-[11px] font-medium text-[#6B7280]">Reserva</p>
                        <p class="text-xs font-bold tabular-nums mt-0.5"
                           :class="item.abono_pagado ? 'text-[#059669]' : 'text-[#111827]'"
                           x-text="formatoCLP(item.monto_abono)"></p>
                        <p class="text-[10px] font-semibold mt-0.5 leading-tight"
                           :class="item.abono_pagado ? 'text-[#059669]' : 'text-[#6B7280]'"
                           x-text="item.abono_pagado ? 'Pagado · ' + etiquetaMetodo(item.metodo_pago_abono) : 'Pendiente'"></p>
                    </div>
                    <div class="rounded-xl p-2.5 border"
                         :class="item.saldo_pagado ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF7F8] border-rose-100'">
                        <p class="text-[11px] font-medium text-[#6B7280]">Saldo evento</p>
                        <p class="text-xs font-bold tabular-nums mt-0.5"
                           :class="item.saldo_pagado ? 'text-[#059669]' : 'text-[#111827]'"
                           x-text="formatoCLP(item.monto_saldo)"></p>
                        <p class="text-[10px] font-semibold mt-0.5 leading-tight"
                           :class="item.saldo_pagado ? 'text-[#059669]' : 'text-[#6B7280]'"
                           x-text="item.saldo_pagado ? 'Pagado · ' + etiquetaMetodo(item.metodo_pago_saldo) : 'Pendiente'"></p>
                    </div>
                </div>

                <!-- Acciones de Cobro (Cuota pendiente: Abono o Saldo) -->
                <template x-if="!item.abono_pagado || !item.saldo_pagado">
                    <div class="space-y-2 pt-0.5">
                        <div class="grid grid-cols-1 gap-2">
                            <button
                                type="button"
                                @click="copiarDatosBancoChile(item, !item.abono_pagado ? 'abono' : 'saldo')"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-xs flex items-center justify-center gap-2 transition"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                                </svg>
                                <span x-text="!item.abono_pagado ? 'Copiar datos Banco de Chile · Reserva (' + formatoCLP(item.monto_abono) + ')' : 'Copiar datos Banco de Chile · Saldo (' + formatoCLP(item.monto_saldo) + ')'"></span>
                            </button>

                            <button
                                type="button"
                                @click="generarYCopiarLink(item, !item.abono_pagado ? 'abono' : 'saldo')"
                                :disabled="cargando"
                                class="w-full min-h-[42px] px-4 py-2 rounded-xl bg-white hover:bg-rose-50 active:scale-[0.99] border border-rose-200 text-[#111827] font-semibold text-xs flex items-center justify-center gap-2 transition disabled:opacity-50"
                            >
                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                                </svg>
                                <span>Link Mercado Pago</span>
                            </button>
                        </div>

                        <!-- Selector rápido de Confirmar Pago -->
                        <template x-if="confirmandoPagoId !== item.id">
                            <button
                                type="button"
                                @click="confirmandoPagoId = item.id"
                                class="w-full min-h-[42px] px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-[#059669] font-semibold text-xs flex items-center justify-center gap-1.5 transition"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span x-text="!item.abono_pagado ? 'Confirmar pago de reserva' : 'Confirmar pago de saldo'"></span>
                            </button>
                        </template>

                        <template x-if="confirmandoPagoId === item.id">
                            <div class="bg-[#FAF7F8] border border-rose-200 rounded-xl p-3 space-y-2">
                                <div class="flex items-center justify-between">
                                    <p class="text-[11px] font-semibold text-[#111827]">Selecciona el medio de pago recibido:</p>
                                    <button type="button" @click="confirmandoPagoId = null" class="text-[11px] font-semibold text-[#6B7280]">Cancelar</button>
                                </div>
                                <div class="grid grid-cols-3 gap-1.5">
                                    <button
                                        type="button"
                                        @click="confirmarPago(item, !item.abono_pagado ? 'abono' : 'saldo', 'bancochile')"
                                        :disabled="cargando"
                                        class="min-h-[38px] px-2 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-rose-200 text-[11px] font-semibold text-[#111827]"
                                    >
                                        Banco de Chile
                                    </button>
                                    <button
                                        type="button"
                                        @click="confirmarPago(item, !item.abono_pagado ? 'abono' : 'saldo', 'mercadopago')"
                                        :disabled="cargando"
                                        class="min-h-[38px] px-2 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-rose-200 text-[11px] font-semibold text-[#111827]"
                                    >
                                        Mercado Pago
                                    </button>
                                    <button
                                        type="button"
                                        @click="confirmarPago(item, !item.abono_pagado ? 'abono' : 'saldo', 'efectivo')"
                                        :disabled="cargando"
                                        class="min-h-[38px] px-2 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-rose-200 text-[11px] font-semibold text-[#111827]"
                                    >
                                        Efectivo
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Editar / Eliminar -->
                <div class="grid grid-cols-2 gap-2 pt-1 border-t border-rose-100">
                    <button
                        type="button"
                        @click="editarArriendo(item)"
                        class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#FAF7F8] hover:bg-rose-50 text-[#6B7280] hover:text-[#111827] font-medium text-xs flex items-center justify-center gap-1.5 transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                        <span>Editar arriendo</span>
                    </button>
                    <button
                        type="button"
                        @click="eliminarArriendo(item)"
                        class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#FAF7F8] hover:bg-rose-50 text-[#6B7280] hover:text-rose-700 font-medium text-xs flex items-center justify-center gap-1.5 transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span>Eliminar arriendo</span>
                    </button>
                </div>
            </article>
        </template>
    </div>
</section>
