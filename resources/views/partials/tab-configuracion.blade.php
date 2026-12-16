<section x-show="tab === 'configuracion'" x-transition.opacity.duration.150ms x-cloak class="space-y-4">
    <div>
        <h2 class="text-base font-bold text-[#111827]">Configuración</h2>
        <p class="text-xs text-[#6B7280]">Catálogo de juegos, cobros, reparto y respaldo.</p>
    </div>

    <div class="space-y-4 lg:grid lg:grid-cols-2 lg:gap-6 lg:space-y-0 lg:items-start">
        <!-- Columna 1: Catálogo de Juegos + Respaldo y Cuenta -->
        <div class="space-y-4">
            <!-- 1. Catálogo de Juegos / Inflables -->
            <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#111827]">Catálogo de Juegos / Inflables</h3>
                        <p class="text-[11px] text-[#6B7280]">Se usan para autocompletar el precio en Nuevo arriendo.</p>
                    </div>
                    <template x-if="editandoJuegoId">
                        <button type="button" @click="cancelarEdicionJuego()" class="text-xs font-semibold text-[#6B7280] hover:text-[#111827]">
                            Cancelar
                        </button>
                    </template>
                </div>

                <form @submit.prevent="guardarJuego" class="space-y-2.5 bg-[#FFF5F8] border border-rose-100 rounded-xl p-3">
                    <div class="space-y-1">
                        <label class="block text-[11px] font-semibold text-[#111827]">Nombre del juego o pack</label>
                        <input type="text" x-model="formJuego.nombre" required placeholder="Ej. Castillo Princesa 4x4"
                            class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-[#FFF5F8] text-xs text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold text-[#111827]">Tipo de equipo</label>
                            <select x-model="formJuego.tipo_equipo" required
                                class="w-full px-2.5 py-2 rounded-xl border border-rose-200 bg-[#FFF5F8] text-xs text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                                <option value="pack">Pack Completo</option>
                                <option value="inflable">Solo Inflable</option>
                                <option value="trampolin">Solo Trampolín</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold text-[#111827]">Precio base (CLP)</label>
                            <input type="number" min="1000" step="500" x-model.number="formJuego.precio_base" required placeholder="50000"
                                class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-[#FFF5F8] text-xs font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                        </div>
                    </div>

                    <button type="submit" :disabled="cargando"
                        class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs flex items-center justify-center gap-1.5 transition disabled:opacity-50">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span x-text="editandoJuegoId ? 'Guardar cambios del juego' : 'Agregar al catálogo'"></span>
                    </button>
                </form>

                <template x-if="juegos.length === 0">
                    <p class="text-xs text-[#6B7280] text-center py-2">Aún no hay juegos en el catálogo.</p>
                </template>

                <div class="space-y-2">
                    <template x-for="j in juegos" :key="j.id">
                        <div class="rounded-xl border p-3 flex items-center justify-between gap-2"
                             :class="j.activo ? 'bg-white border-rose-100' : 'bg-[#FFF5F8] border-rose-100 opacity-70'">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-bold text-[#111827] truncate" x-text="j.nombre"></p>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold"
                                          :class="j.activo ? 'bg-emerald-50 text-[#059669]' : 'bg-gray-100 text-[#6B7280]'"
                                          x-text="j.activo ? 'Activo' : 'Inactivo'"></span>
                                </div>
                                <p class="text-[11px] text-[#6B7280] tabular-nums mt-0.5"
                                   x-text="etiquetaEquipo(j.tipo_equipo) + ' · ' + formatoCLP(j.precio_base)"></p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click="toggleJuego(j)"
                                    class="px-2 py-1.5 rounded-lg border border-rose-200 bg-[#FFF5F8] text-[11px] font-semibold text-[#111827] hover:bg-rose-50"
                                    x-text="j.activo ? 'Pausar' : 'Activar'"></button>
                                <button type="button" @click="editarJuego(j)"
                                    class="px-2 py-1.5 rounded-lg border border-rose-200 bg-[#FFF5F8] text-[11px] font-semibold text-[#6B7280] hover:text-[#111827]">
                                    Editar
                                </button>
                                <button type="button" @click="eliminarJuego(j)"
                                    class="px-2 py-1.5 rounded-lg border border-rose-200 bg-[#FFF5F8] text-[11px] font-semibold text-rose-700 hover:bg-rose-50">
                                    Quitar
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 4. Respaldo y Cuenta -->
            <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
                <div>
                    <h3 class="text-sm font-bold text-[#111827]">Respaldo y Cuenta</h3>
                    <p class="text-[11px] text-[#6B7280]">Descarga tus registros o cierra la sesión actual.</p>
                </div>

                <a
                    :href="urlExportarCsv()"
                    class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-[#FFF5F8] hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-[#111827] flex items-center justify-center gap-2 transition"
                >
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span x-text="'Exportar arriendos de ' + etiquetaPeriodo() + ' (CSV)'"></span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-white hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 flex items-center justify-center gap-2 transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Columna 2: Cobros y Transferencia + Reparto y Calendario Público -->
        <form @submit.prevent="guardarConfiguracion" class="space-y-4">
            <!-- 2. Cobros y Transferencia -->
            <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-[#111827]">Cobros y Transferencia</h3>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold border"
                          :class="mercadopagoConfigurado ? 'bg-emerald-50 text-[#059669] border-emerald-200' : 'bg-[#FFF5F8] text-[#6B7280] border-rose-200'"
                          x-text="mercadopagoConfigurado ? 'Mercado Pago: Activo' : 'Mercado Pago: Inactivo'"></span>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Banco</label>
                    <input type="text" x-model="formConfig.banco_nombre" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Nombre del titular</label>
                    <input type="text" x-model="formConfig.banco_titular" placeholder="Nombre completo"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-[#111827]">RUT titular</label>
                        <input type="text" x-model="formConfig.banco_rut" placeholder="12.345.678-9"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-[#111827]">Tipo de cuenta</label>
                        <select x-model="formConfig.banco_tipo_cuenta" required
                            class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                            <option value="Cuenta Corriente">Cuenta Corriente</option>
                            <option value="Cuenta FAN">Cuenta FAN</option>
                            <option value="Cuenta Vista">Cuenta Vista</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Número de cuenta</label>
                    <input type="text" x-model="formConfig.banco_numero_cuenta" placeholder="00-000-00000-00"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Correo para comprobantes</label>
                    <input type="email" x-model="formConfig.banco_correo" placeholder="correo@ejemplo.cl"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Link PagoClick / Mi Banco (opcional)</label>
                    <input type="url" x-model="formConfig.banco_link_cobro" placeholder="https://..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <!-- 3. Reparto y Calendario Público -->
            <div class="bg-white rounded-2xl border border-rose-200 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
                <h3 class="text-sm font-bold text-[#111827]">Reparto y Calendario Público</h3>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-[#111827]">Tu porcentaje (%)</label>
                        <input type="number" min="0" max="100" x-model.number="formConfig.porcentaje_ella" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-[#6B7280]">Porcentaje de tu papá (%)</label>
                        <input type="number" :value="Math.max(0, 100 - (Number(formConfig.porcentaje_ella) || 0))" readonly
                            class="w-full px-3.5 py-2.5 rounded-xl border border-rose-100 bg-[#FFF5F8] text-sm font-bold text-[#6B7280] tabular-nums">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Inversión inicial a recuperar (CLP)</label>
                    <input type="number" min="0" step="10000" x-model.number="formConfig.inversion_inicial" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Monto de reserva por defecto (CLP)</label>
                    <input type="number" min="0" step="1000" x-model.number="formConfig.monto_reserva_defecto" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">WhatsApp de contacto para clientes</label>
                    <input type="tel" x-model="formConfig.whatsapp_contacto" placeholder="+56 9 1234 5678"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FFF5F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>

                <button
                    type="button"
                    @click="compartirCalendario()"
                    class="w-full min-h-[42px] px-3 py-2 rounded-xl bg-[#FFF5F8] hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-[#111827] flex items-center justify-center gap-2 transition"
                >
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                    </svg>
                    <span>Copiar enlace del calendario público</span>
                </button>
            </div>

            <button
                type="submit"
                :disabled="cargando"
                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition disabled:opacity-50"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span>Guardar configuración</span>
            </button>
        </form>
    </div>
</section>
