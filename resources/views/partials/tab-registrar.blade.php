<section x-show="tab === 'registrar'" x-transition.opacity.duration.150ms x-cloak class="space-y-4">
    <!-- Selector Arriendo / Gasto -->
    <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-1.5 grid grid-cols-2 gap-1.5">
        <button
            type="button"
            @click="modoRegistro = 'arriendo'"
            class="min-h-[42px] px-3 py-2 rounded-xl font-semibold text-xs flex items-center justify-center gap-1.5 transition"
            :class="modoRegistro === 'arriendo' ? 'bg-rose-600 text-white' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span x-text="editandoArriendoId ? 'Editando arriendo' : 'Nuevo arriendo'"></span>
        </button>
        <button
            type="button"
            @click="modoRegistro = 'gasto'"
            class="min-h-[42px] px-3 py-2 rounded-xl font-semibold text-xs flex items-center justify-center gap-1.5 transition"
            :class="modoRegistro === 'gasto' ? 'bg-rose-600 text-white' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" />
            </svg>
            <span x-text="editandoGastoId ? 'Editando gasto' : 'Registrar gasto'"></span>
        </button>
    </div>

    <!-- FORMULARIO ARRIENDO (CREAR / EDITAR) -->
    <form
        x-show="modoRegistro === 'arriendo'"
        @submit.prevent="guardarArriendo"
        class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3.5"
    >
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-[#111827]" x-text="editandoArriendoId ? 'Editar arriendo' : 'Nuevo arriendo'"></h2>
                <p class="text-xs text-[#6B7280]">Valores en pesos chilenos (CLP).</p>
            </div>
            <template x-if="editandoArriendoId">
                <button
                    type="button"
                    @click="cancelarEdicionArriendo()"
                    class="px-3 py-1.5 rounded-xl bg-[#FFF5F8] border border-rose-200 text-xs font-semibold text-[#6B7280]"
                >
                    Cancelar edición
                </button>
            </template>
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Nombre del cliente</label>
            <input
                type="text"
                x-model="formArriendo.cliente_nombre"
                required
                placeholder="Nombre completo"
                class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
            >
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Teléfono / WhatsApp</label>
            <input
                type="tel"
                x-model="formArriendo.cliente_telefono"
                required
                placeholder="+56 9 0000 0000"
                class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
            >
        </div>

        <template x-if="juegosActivos().length > 0">
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Catálogo rápido (autocompletar precio)</label>
                <select
                    x-model="juegoSeleccionadoId"
                    @change="seleccionarJuegoCatalogo(juegoSeleccionadoId)"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
                    <option value="">Seleccionar juego del catálogo...</option>
                    <template x-for="j in juegosActivos()" :key="j.id">
                        <option :value="j.id" x-text="j.nombre + ' — ' + formatoCLP(j.precio_base)"></option>
                    </template>
                </select>
            </div>
        </template>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Equipo reservado</label>
            <select
                x-model="formArriendo.equipo"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-semibold text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
            >
                <option value="pack">Pack Completo (Inflable + Trampolín)</option>
                <option value="inflable">Solo Juego Inflable</option>
                <option value="trampolin">Solo Trampolín</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Fecha del evento</label>
                <input
                    type="date"
                    x-model="formArriendo.fecha_evento"
                    required
                    class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Hora de inicio</label>
                <input
                    type="time"
                    x-model="formArriendo.hora_inicio"
                    required
                    class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Dirección y comuna</label>
            <input
                type="text"
                x-model="formArriendo.direccion"
                required
                placeholder="Calle, número y comuna"
                class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
            >
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Precio total (CLP)</label>
            <input
                type="number"
                min="1000"
                step="500"
                x-model.number="formArriendo.precio_total"
                required
                placeholder="50000"
                class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-base font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500"
            >
        </div>

        <!-- Monto de reserva editable y saldo automático -->
        <div class="bg-[#FFF5F8] border border-rose-100 rounded-xl p-3 grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
            <div class="space-y-1">
                <label class="block text-[11px] font-semibold text-[#111827]">Monto de reserva / abono (CLP)</label>
                <input
                    type="number"
                    min="0"
                    step="500"
                    :max="formArriendo.precio_total || null"
                    x-model.number="formArriendo.monto_abono"
                    required
                    placeholder="10000"
                    class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>
            <div class="bg-white rounded-xl border border-rose-100 px-3 py-2">
                <p class="text-[11px] font-medium text-[#6B7280]">Saldo a cobrar en el evento</p>
                <p class="text-base font-bold text-[#111827] tabular-nums mt-0.5" x-text="formatoCLP(saldoCalculado())"></p>
            </div>
        </div>

        <template x-if="!editandoArriendoId">
            <div class="space-y-2">
                <label class="flex items-center gap-2.5 bg-[#FFF5F8] border border-rose-100 rounded-xl p-3 cursor-pointer">
                    <input type="checkbox" x-model="formArriendo.abono_pagado" class="w-4 h-4 accent-rose-600 rounded">
                    <span class="text-xs font-semibold text-[#111827]">Reserva ya pagada</span>
                </label>

                <div x-show="formArriendo.abono_pagado" class="grid grid-cols-3 gap-1.5">
                    <button type="button" @click="formArriendo.metodo_pago_abono = 'bancochile'"
                        class="min-h-[40px] px-2 py-2 rounded-xl text-[11px] font-semibold border transition"
                        :class="formArriendo.metodo_pago_abono === 'bancochile' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-[#6B7280] border-rose-200'">
                        Banco de Chile
                    </button>
                    <button type="button" @click="formArriendo.metodo_pago_abono = 'mercadopago'"
                        class="min-h-[40px] px-2 py-2 rounded-xl text-[11px] font-semibold border transition"
                        :class="formArriendo.metodo_pago_abono === 'mercadopago' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-[#6B7280] border-rose-200'">
                        Mercado Pago
                    </button>
                    <button type="button" @click="formArriendo.metodo_pago_abono = 'efectivo'"
                        class="min-h-[40px] px-2 py-2 rounded-xl text-[11px] font-semibold border transition"
                        :class="formArriendo.metodo_pago_abono === 'efectivo' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-[#6B7280] border-rose-200'">
                        Efectivo
                    </button>
                </div>
            </div>
        </template>

        <div class="space-y-1">
            <label class="block text-xs font-semibold text-[#111827]">Notas (observaciones)</label>
            <textarea
                rows="2"
                x-model="formArriendo.notas"
                placeholder="Indicaciones de acceso o detalles del evento"
                class="w-full px-3.5 py-2 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
            ></textarea>
        </div>

        <button
            type="submit"
            :disabled="cargando"
            class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition disabled:opacity-50"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
            <span x-text="editandoArriendoId ? 'Actualizar arriendo' : 'Guardar arriendo'"></span>
        </button>
    </form>

    <!-- FORMULARIO GASTO (CREAR / EDITAR) -->
    <div x-show="modoRegistro === 'gasto'" class="space-y-4 lg:grid lg:grid-cols-2 lg:gap-6 lg:space-y-0 lg:items-start">
        <form
            @submit.prevent="guardarGasto"
            class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3.5"
        >
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#111827]" x-text="editandoGastoId ? 'Editar gasto' : 'Registrar gasto'"></h2>
                    <p class="text-xs text-[#6B7280]">Se descuenta antes del reparto.</p>
                </div>
                <template x-if="editandoGastoId">
                    <button
                        type="button"
                        @click="cancelarEdicionGasto()"
                        class="px-3 py-1.5 rounded-xl bg-[#FFF5F8] border border-rose-200 text-xs font-semibold text-[#6B7280]"
                    >
                        Cancelar edición
                    </button>
                </template>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-[#111827]">Categoría</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="formGasto.categoria = 'bencina'"
                        class="min-h-[42px] px-3 py-2 rounded-xl text-xs font-semibold border transition"
                        :class="formGasto.categoria === 'bencina' ? 'bg-rose-600 text-white border-rose-600' : 'bg-[#FFF5F8] text-[#111827] border-rose-200'">
                        Bencina
                    </button>
                    <button type="button" @click="formGasto.categoria = 'limpieza'"
                        class="min-h-[42px] px-3 py-2 rounded-xl text-xs font-semibold border transition"
                        :class="formGasto.categoria === 'limpieza' ? 'bg-rose-600 text-white border-rose-600' : 'bg-[#FFF5F8] text-[#111827] border-rose-200'">
                        Limpieza
                    </button>
                    <button type="button" @click="formGasto.categoria = 'mantenimiento'"
                        class="min-h-[42px] px-3 py-2 rounded-xl text-xs font-semibold border transition"
                        :class="formGasto.categoria === 'mantenimiento' ? 'bg-rose-600 text-white border-rose-600' : 'bg-[#FFF5F8] text-[#111827] border-rose-200'">
                        Mantenimiento
                    </button>
                    <button type="button" @click="formGasto.categoria = 'otro'"
                        class="min-h-[42px] px-3 py-2 rounded-xl text-xs font-semibold border transition"
                        :class="formGasto.categoria === 'otro' ? 'bg-rose-600 text-white border-rose-600' : 'bg-[#FFF5F8] text-[#111827] border-rose-200'">
                        Otro
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Monto (CLP)</label>
                    <input
                        type="number"
                        min="100"
                        step="100"
                        x-model.number="formGasto.monto"
                        required
                        placeholder="15000"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-base font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500"
                    >
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Fecha</label>
                    <input
                        type="date"
                        x-model="formGasto.fecha"
                        required
                        class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                    >
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Descripción (opcional)</label>
                <input
                    type="text"
                    x-model="formGasto.descripcion"
                    placeholder="Detalle del gasto"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <button
                type="submit"
                :disabled="cargando"
                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition disabled:opacity-50"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span x-text="editandoGastoId ? 'Actualizar gasto' : 'Guardar gasto'"></span>
            </button>
        </form>

        <!-- Gastos del período -->
        <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
            <h3 class="text-sm font-semibold text-[#111827]">Gastos · <span class="text-rose-600" x-text="etiquetaPeriodo()"></span></h3>
            <template x-if="gastosPeriodo.length === 0">
                <p class="text-xs text-[#6B7280] text-center py-4">No hay gastos registrados en este período.</p>
            </template>
            <template x-for="g in gastosPeriodo" :key="g.id">
                <div class="bg-[#FFF5F8] border border-rose-100 rounded-xl p-3 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#111827] capitalize" x-text="g.categoria"></p>
                            <p class="text-xs text-[#6B7280] truncate" x-text="g.descripcion || 'Sin descripción'"></p>
                            <p class="text-[11px] text-[#6B7280] tabular-nums mt-0.5" x-text="formatoFecha(g.fecha)"></p>
                        </div>
                        <p class="text-sm font-bold text-[#111827] tabular-nums shrink-0" x-text="'-' + formatoCLP(g.monto)"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-1 border-t border-rose-100">
                        <button
                            type="button"
                            @click="editarGasto(g)"
                            class="min-h-[34px] px-2.5 py-1 rounded-lg bg-white border border-rose-200 text-[11px] font-semibold text-[#6B7280] hover:text-[#111827]"
                        >
                            Editar gasto
                        </button>
                        <button
                            type="button"
                            @click="eliminarGasto(g)"
                            class="min-h-[34px] px-2.5 py-1 rounded-lg bg-white border border-rose-200 text-[11px] font-semibold text-[#6B7280] hover:text-rose-700"
                        >
                            Eliminar gasto
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
