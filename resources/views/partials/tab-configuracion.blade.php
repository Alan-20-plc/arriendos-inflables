<section x-show="tab === 'configuracion'" x-transition.opacity.duration.150ms x-cloak class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-[#111827]">Configuración</h2>
            <p class="text-xs text-[#6B7280]">Datos bancarios, reparto 50/50 y calendario público.</p>
        </div>
        <button
            type="button"
            @click="tab = 'inicio'"
            class="px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-xs font-semibold text-[#6B7280]"
        >
            Volver
        </button>
    </div>

    <!-- Estado de Mercado Pago (movido aquí para limpiar el Inicio) -->
    <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-3.5 flex items-start gap-2.5">
        <svg class="w-5 h-5 shrink-0 mt-0.5" :class="mercadopagoConfigurado ? 'text-[#059669]' : 'text-rose-600'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <div class="text-xs text-[#6B7280] leading-relaxed">
            <template x-if="!mercadopagoConfigurado">
                <div>
                    <span class="font-semibold text-[#111827]">Mercado Pago pendiente de configuración:</span>
                    agrega <code class="bg-rose-50 text-rose-700 px-1 py-0.5 rounded">MERCADOPAGO_ACCESS_TOKEN</code> en <code class="bg-rose-50 text-rose-700 px-1 py-0.5 rounded">.env</code> para generar links de pago automáticos.
                </div>
            </template>
            <template x-if="mercadopagoConfigurado">
                <div>
                    <span class="font-semibold text-[#059669]">Mercado Pago conectado:</span>
                    la generación de links de pago y el webhook automático están activos.
                </div>
            </template>
        </div>
    </div>

    <form @submit.prevent="guardarConfiguracion" class="space-y-4">
        <!-- Datos Banco de Chile -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
            <h3 class="text-sm font-bold text-[#111827]">Datos Banco de Chile ($0 comisión)</h3>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Banco</label>
                <input type="text" x-model="formConfig.banco_nombre" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Nombre del titular</label>
                <input type="text" x-model="formConfig.banco_titular" placeholder="Nombre completo"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">RUT titular</label>
                    <input type="text" x-model="formConfig.banco_rut" placeholder="12.345.678-9"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Tipo de cuenta</label>
                    <select x-model="formConfig.banco_tipo_cuenta" required
                        class="w-full px-3 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                        <option value="Cuenta Corriente">Cuenta Corriente</option>
                        <option value="Cuenta FAN">Cuenta FAN</option>
                        <option value="Cuenta Vista">Cuenta Vista</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Número de cuenta</label>
                <input type="text" x-model="formConfig.banco_numero_cuenta" placeholder="00-000-00000-00"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Correo para comprobantes</label>
                <input type="email" x-model="formConfig.banco_correo" placeholder="correo@ejemplo.cl"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Link PagoClick / Mi Banco (opcional)</label>
                <input type="url" x-model="formConfig.banco_link_cobro" placeholder="https://..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>
        </div>

        <!-- Reparto e Inversión -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
            <h3 class="text-sm font-bold text-[#111827]">Reparto e Inversión</h3>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#111827]">Tu porcentaje (%)</label>
                    <input type="number" min="0" max="100" x-model.number="formConfig.porcentaje_ella" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-[#6B7280]">Porcentaje de tu papá (%)</label>
                    <input type="number" :value="Math.max(0, 100 - (Number(formConfig.porcentaje_ella) || 0))" readonly
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-100 bg-rose-50/50 text-sm font-bold text-[#6B7280] tabular-nums">
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">Inversión inicial a recuperar (CLP)</label>
                <input type="number" min="0" step="10000" x-model.number="formConfig.inversion_inicial" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm font-bold text-[#111827] tabular-nums focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>
        </div>

        <!-- WhatsApp para Calendario Público -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-4 space-y-3">
            <h3 class="text-sm font-bold text-[#111827]">Calendario público de disponibilidad</h3>
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-[#111827]">WhatsApp de contacto para clientes</label>
                <input type="tel" x-model="formConfig.whatsapp_contacto" placeholder="+56 9 1234 5678"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500">
                <p class="text-[11px] text-[#6B7280]">Se usará en el botón "Consultar disponibilidad por WhatsApp" del calendario público.</p>
            </div>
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

    <form method="POST" action="{{ route('logout') }}" class="pt-2">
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
</section>
