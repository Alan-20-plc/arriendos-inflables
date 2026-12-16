@extends('layouts.app')

@section('content')
<div
    x-data="arriendosApp(@js($initialData))"
    class="max-w-md lg:max-w-none mx-auto min-h-screen bg-[#FDE8EF] relative flex flex-col lg:flex-row border-x lg:border-x-0 border-rose-200"
>
    <!-- Toast / Banner discreto de estado -->
    <div
        x-show="notificacion.visible"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="-translate-y-4 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-4 opacity-0"
        x-cloak
        @click="notificacion.visible = false"
        class="fixed top-3 left-1/2 -translate-x-1/2 w-[92%] max-w-md z-50 cursor-pointer"
    >
        <div class="bg-white/95 backdrop-blur-md border border-rose-200 shadow-lg rounded-2xl p-3.5 flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                 :class="notificacion.tipo === 'error' ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-[#059669]'">
                <template x-if="notificacion.tipo === 'error'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </template>
                <template x-if="notificacion.tipo !== 'error'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </template>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-[#111827]" x-text="notificacion.titulo"></p>
                <p class="text-xs text-[#6B7280] leading-snug mt-0.5" x-text="notificacion.mensaje"></p>
            </div>
        </div>
    </div>

    <!-- Columna Principal (Header + Contenido) -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        <!-- Header sobrio -->
        <header class="safe-top bg-white/95 backdrop-blur-md border-b border-rose-100 px-4 lg:px-8 pb-3 lg:py-4 sticky top-0 z-30">
            <div class="flex items-center justify-between gap-2 lg:max-w-6xl lg:mx-auto">
                <div>
                    <h1 class="text-base lg:text-lg font-bold text-[#111827] tracking-tight">Gestión de Arriendos</h1>
                    <p class="text-xs text-[#6B7280]" x-text="etiquetaPeriodo()"></p>
                </div>
                <span class="hidden lg:inline-flex items-center px-3 py-1 rounded-xl bg-rose-50 border border-rose-100 text-xs font-semibold text-rose-700"
                      x-text="etiquetaPeriodo()"></span>
            </div>
        </header>

        <!-- Contenido Principal -->
        <main class="flex-1 px-4 pt-4 pb-28 lg:px-8 lg:py-6 lg:pb-12 lg:max-w-6xl lg:w-full lg:mx-auto space-y-4">
            @include('partials.tab-inicio')
            @include('partials.tab-registrar')
            @include('partials.tab-ganancias')
            @include('partials.tab-configuracion')
        </main>
    </div>

    <!-- Barra de Navegación: Inferior fija en móvil / Lateral izquierda fija en PC (lg:) -->
    <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md lg:inset-y-0 lg:left-0 lg:translate-x-0 lg:w-64 lg:max-w-none bg-[#FFF5F8] backdrop-blur-md border-t lg:border-t-0 lg:border-r border-rose-200 z-40 safe-bottom px-2 pt-2 lg:p-5 lg:flex lg:flex-col lg:justify-between">
        <div>
            <div class="hidden lg:block px-2 pb-5 mb-4 border-b border-rose-100">
                <p class="text-sm font-bold text-[#111827]">Arriendos Inflables</p>
                <p class="text-xs text-[#6B7280] mt-0.5">Panel de administración</p>
            </div>

            <div class="grid grid-cols-4 gap-1 lg:flex lg:flex-col lg:gap-1.5">
                <button
                    type="button"
                    @click="tab = 'inicio'"
                    class="min-h-[52px] lg:min-h-0 px-2 lg:px-3.5 py-1.5 lg:py-2.5 rounded-xl flex flex-col lg:flex-row items-center justify-center lg:justify-start gap-1 lg:gap-3 transition"
                    :class="tab === 'inicio' ? 'text-rose-600 bg-[#FCE7F3]' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <span class="text-[11px] lg:text-sm font-semibold leading-none">Agenda</span>
                </button>

                <button
                    type="button"
                    @click="tab = 'registrar'"
                    class="min-h-[52px] lg:min-h-0 px-2 lg:px-3.5 py-1.5 lg:py-2.5 rounded-xl flex flex-col lg:flex-row items-center justify-center lg:justify-start gap-1 lg:gap-3 transition"
                    :class="tab === 'registrar' ? 'text-rose-600 bg-[#FCE7F3]' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span class="text-[11px] lg:text-sm font-semibold leading-none">Registrar</span>
                </button>

                <button
                    type="button"
                    @click="tab = 'ganancias'"
                    class="min-h-[52px] lg:min-h-0 px-2 lg:px-3.5 py-1.5 lg:py-2.5 rounded-xl flex flex-col lg:flex-row items-center justify-center lg:justify-start gap-1 lg:gap-3 transition"
                    :class="tab === 'ganancias' ? 'text-rose-600 bg-[#FCE7F3]' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <span class="text-[11px] lg:text-sm font-semibold leading-none">Ganancias</span>
                </button>

                <button
                    type="button"
                    @click="tab = 'configuracion'"
                    class="min-h-[52px] lg:min-h-0 px-2 lg:px-3.5 py-1.5 lg:py-2.5 rounded-xl flex flex-col lg:flex-row items-center justify-center lg:justify-start gap-1 lg:gap-3 transition"
                    :class="tab === 'configuracion' ? 'text-rose-600 bg-[#FCE7F3]' : 'text-[#6B7280] hover:bg-[#FFF5F8]'"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <span class="text-[11px] lg:text-sm font-semibold leading-none">Config.</span>
                </button>
            </div>
        </div>
    </nav>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('arriendosApp', (initialData) => ({
        tab: 'inicio',
        modoRegistro: 'arriendo',
        cargando: false,
        editandoArriendoId: null,
        editandoGastoId: null,
        editandoJuegoId: null,
        confirmandoPagoId: null,
        juegoSeleccionadoId: '',

        mercadopagoConfigurado: initialData.mercadopago_configurado,
        urlCalendarioPublico: initialData.url_calendario_publico,
        configuracion: initialData.configuracion,
        filtro: initialData.filtro,
        resumen: initialData.resumen,
        proximosArriendos: initialData.proximos_arriendos,
        gastosPeriodo: initialData.gastos_periodo,
        juegos: initialData.juegos || [],

        notificacion: {
            visible: false,
            titulo: '',
            mensaje: '',
            tipo: 'ok',
            timer: null,
        },

        formConfig: {
            banco_nombre: initialData.configuracion.banco_nombre || 'Banco de Chile',
            banco_titular: initialData.configuracion.banco_titular || '',
            banco_rut: initialData.configuracion.banco_rut || '',
            banco_tipo_cuenta: initialData.configuracion.banco_tipo_cuenta || 'Cuenta Corriente',
            banco_numero_cuenta: initialData.configuracion.banco_numero_cuenta || '',
            banco_correo: initialData.configuracion.banco_correo || '',
            banco_link_cobro: initialData.configuracion.banco_link_cobro || '',
            porcentaje_ella: initialData.configuracion.porcentaje_ella ?? 50,
            inversion_inicial: initialData.configuracion.inversion_inicial ?? 1800000,
            monto_reserva_defecto: initialData.configuracion.monto_reserva_defecto ?? 10000,
            whatsapp_contacto: initialData.configuracion.whatsapp_contacto || '',
        },

        formArriendo: {
            cliente_nombre: '',
            cliente_telefono: '',
            fecha_evento: new Date().toISOString().slice(0, 10),
            hora_inicio: '15:00',
            direccion: '',
            equipo: 'pack',
            precio_total: 50000,
            monto_abono: initialData.configuracion.monto_reserva_defecto ?? 10000,
            abono_pagado: false,
            metodo_pago_abono: 'bancochile',
            notas: '',
        },

        formGasto: {
            categoria: 'bencina',
            monto: '',
            fecha: new Date().toISOString().slice(0, 10),
            descripcion: '',
        },

        formJuego: {
            nombre: '',
            tipo_equipo: 'pack',
            precio_base: '',
            activo: true,
        },

        parseCLP(valor) {
            const digits = String(valor ?? '').replace(/\D+/g, '');
            return digits === '' ? 0 : parseInt(digits, 10);
        },

        formatInputCLP(valor) {
            const digits = String(valor ?? '').replace(/\D+/g, '');
            if (digits === '') return '';
            return parseInt(digits, 10).toLocaleString('es-CL');
        },

        init() {
            this._fromPopstate = false;
            window.history.replaceState({ tab: 'agenda' }, '');

            this.$watch('tab', (newTab, oldTab) => {
                if (this._fromPopstate) return;
                if (newTab !== 'inicio' && newTab !== oldTab) {
                    window.history.pushState({ tab: newTab }, '');
                }
            });

            ['confirmandoPagoId', 'editandoArriendoId', 'editandoGastoId', 'editandoJuegoId'].forEach((prop) => {
                this.$watch(prop, (val, oldVal) => {
                    if (this._fromPopstate) return;
                    if (val !== null && oldVal === null) {
                        window.history.pushState({ modal: prop, tab: this.tab }, '');
                    }
                });
            });

            window.addEventListener('popstate', () => {
                if (window.__iaChat && window.__iaChat.isOpen()) {
                    window.__iaChat.close();
                    return;
                }

                if (
                    this.confirmandoPagoId !== null ||
                    this.editandoArriendoId !== null ||
                    this.editandoGastoId !== null ||
                    this.editandoJuegoId !== null
                ) {
                    this._fromPopstate = true;
                    this.confirmandoPagoId = null;
                    if (this.editandoArriendoId !== null) this.cancelarEdicionArriendo();
                    if (this.editandoGastoId !== null) this.cancelarEdicionGasto();
                    if (this.editandoJuegoId !== null) this.cancelarEdicionJuego();
                    this.$nextTick(() => {
                        this._fromPopstate = false;
                    });
                    return;
                }

                if (this.tab !== 'inicio') {
                    this._fromPopstate = true;
                    this.tab = 'inicio';
                    window.history.replaceState({ tab: 'agenda' }, '');
                    this.$nextTick(() => {
                        this._fromPopstate = false;
                    });
                }
            });

            const clpFields = [
                { selector: 'input[x-model\\.number="formArriendo.precio_total"]', obj: 'formArriendo', key: 'precio_total' },
                { selector: 'input[x-model\\.number="formArriendo.monto_abono"]', obj: 'formArriendo', key: 'monto_abono' },
                { selector: 'input[x-model\\.number="formGasto.monto"]', obj: 'formGasto', key: 'monto' },
                { selector: 'input[x-model\\.number="formJuego.precio_base"]', obj: 'formJuego', key: 'precio_base' },
                { selector: 'input[x-model\\.number="formConfig.inversion_inicial"]', obj: 'formConfig', key: 'inversion_inicial' },
                { selector: 'input[x-model\\.number="formConfig.monto_reserva_defecto"]', obj: 'formConfig', key: 'monto_reserva_defecto' },
            ];

            this.$nextTick(() => {
                clpFields.forEach(({ selector, obj, key }) => {
                    const el = this.$root.querySelector(selector);
                    if (!el) return;

                    el.type = 'text';
                    el.setAttribute('inputmode', 'numeric');
                    el.removeAttribute('step');
                    el.value = this.formatInputCLP(this[obj][key]);

                    el.addEventListener('input', (e) => {
                        e.stopImmediatePropagation();
                        const formatted = this.formatInputCLP(el.value);
                        el.value = formatted;
                        this[obj][key] = formatted;
                    }, true);

                    this.$watch(`${obj}.${key}`, (val) => {
                        const formatted = this.formatInputCLP(val);
                        if (el.value !== formatted) {
                            el.value = formatted;
                        }
                    });
                });
            });
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        },

        formatoCLP(valor) {
            const num = Math.round(Number(valor) || 0);
            const signo = num < 0 ? '-' : '';
            const abs = Math.abs(num).toLocaleString('es-CL');
            return `${signo}$${abs}`;
        },

        formatoFecha(fechaStr) {
            if (!fechaStr) return '';
            const [y, m, d] = fechaStr.split('-');
            return `${d}/${m}/${y}`;
        },

        etiquetaPeriodo() {
            const meses = [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];
            if (this.filtro.mes === 'all') {
                return `Año ${this.filtro.anio}`;
            }
            const idx = parseInt(this.filtro.mes, 10) - 1;
            return `${meses[idx] || ''} ${this.filtro.anio}`;
        },

        etiquetaEstado(estado) {
            if (estado === 'pagado') return 'Pagado 100%';
            if (estado === 'reservado') return 'Reserva pagada';
            return 'Pendiente reserva';
        },

        etiquetaEquipo(equipo) {
            if (equipo === 'inflable') return 'Solo Juego Inflable';
            if (equipo === 'trampolin') return 'Solo Trampolín';
            return 'Pack Completo (Inflable + Trampolín)';
        },

        etiquetaMetodo(metodo) {
            if (metodo === 'bancochile' || metodo === 'transferencia') return 'Banco de Chile';
            if (metodo === 'mercadopago') return 'Mercado Pago';
            if (metodo === 'efectivo') return 'Efectivo';
            return 'Pagado';
        },

        saldoCalculado() {
            const total = this.parseCLP(this.formArriendo.precio_total);
            const reserva = this.parseCLP(this.formArriendo.monto_abono);
            return Math.max(0, total - reserva);
        },

        irARegistrar(modo, categoriaGasto = 'bencina') {
            this.modoRegistro = modo;
            if (modo === 'gasto') {
                this.formGasto.categoria = categoriaGasto;
            }
            this.tab = 'registrar';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        mostrarNotificacion(titulo, mensaje, tipo = 'ok') {
            if (this.notificacion.timer) {
                clearTimeout(this.notificacion.timer);
            }
            this.notificacion.titulo = titulo;
            this.notificacion.mensaje = mensaje;
            this.notificacion.tipo = tipo;
            this.notificacion.visible = true;

            this.notificacion.timer = setTimeout(() => {
                this.notificacion.visible = false;
            }, 5000);
        },

        async cargarResumen() {
            const params = new URLSearchParams({
                mes: this.filtro.mes,
                anio: this.filtro.anio,
            });
            const res = await fetch(`/resumen?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                this.mercadopagoConfigurado = data.mercadopago_configurado;
                this.configuracion = data.configuracion;
                this.resumen = data.resumen;
                this.proximosArriendos = data.proximos_arriendos;
                this.gastosPeriodo = data.gastos_periodo;
                this.juegos = data.juegos || [];
            }
        },

        juegosActivos() {
            return (this.juegos || []).filter((j) => j.activo);
        },

        seleccionarJuegoCatalogo(juegoId) {
            const juego = (this.juegos || []).find((j) => String(j.id) === String(juegoId));
            if (!juego) return;
            this.formArriendo.equipo = juego.tipo_equipo;
            this.formArriendo.precio_total = juego.precio_base;
            if (!this.formArriendo.notas) {
                this.formArriendo.notas = juego.nombre;
            }
        },

        urlExportarCsv() {
            const params = new URLSearchParams({
                mes: this.filtro.mes,
                anio: this.filtro.anio,
            });
            return `/arriendos/exportar-csv?${params.toString()}`;
        },

        async compartirCalendario() {
            const url = this.urlCalendarioPublico || `${window.location.origin}/disponibilidad`;
            try {
                await navigator.clipboard.writeText(url);
                this.mostrarNotificacion(
                    'Link del calendario copiado para enviar por WhatsApp',
                    url
                );
            } catch (e) {
                prompt('Copia el link público de disponibilidad:', url);
            }
        },

        async copiarDatosBancoChile(arriendo, tipo) {
            const cfg = this.configuracion || {};
            if (!cfg.banco_titular || !cfg.banco_numero_cuenta) {
                this.mostrarNotificacion(
                    'Faltan datos bancarios',
                    'Completa los datos de Banco de Chile en Configuración antes de copiarlos.',
                    'error'
                );
                this.tab = 'configuracion';
                return;
            }

            const monto = tipo === 'abono' ? arriendo.monto_abono : arriendo.monto_saldo;
            const concepto = tipo === 'abono' ? 'la reserva / abono' : 'el saldo restante del evento';
            let texto = `Hola ${arriendo.cliente_nombre}, te comparto los datos para transferir ${concepto} de tu arriendo (${this.formatoFecha(arriendo.fecha_evento)} a las ${arriendo.hora_inicio} hrs):\n\n`;
            texto += `Monto a transferir: ${this.formatoCLP(monto)}\n`;
            if (tipo === 'abono' && arriendo.monto_saldo > 0) {
                texto += `Saldo restante el día del evento: ${this.formatoCLP(arriendo.monto_saldo)}\n`;
            }
            texto += `Banco: ${cfg.banco_nombre || 'Banco de Chile'}\n`;
            texto += `Tipo de cuenta: ${cfg.banco_tipo_cuenta || 'Cuenta Corriente'}\n`;
            texto += `N° de cuenta: ${cfg.banco_numero_cuenta}\n`;
            texto += `Titular: ${cfg.banco_titular}\n`;
            if (cfg.banco_rut) texto += `RUT: ${cfg.banco_rut}\n`;
            if (cfg.banco_correo) texto += `Correo: ${cfg.banco_correo}\n`;
            if (cfg.banco_link_cobro) texto += `\nLink directo de pago: ${cfg.banco_link_cobro}\n`;

            try {
                await navigator.clipboard.writeText(texto);
                this.mostrarNotificacion('Datos de Banco de Chile copiados', `Monto: ${this.formatoCLP(monto)}.`);
            } catch (e) {
                prompt('Copia los datos bancarios:', texto);
            }
        },

        async generarYCopiarLink(arriendo, tipo) {
            this.cargando = true;
            try {
                const res = await fetch(`/arriendos/${arriendo.id}/link-pago`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify({ tipo }),
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    this.mostrarNotificacion(
                        'No se pudo generar el link',
                        data.message || 'Verifica la configuración de Mercado Pago en .env.',
                        'error'
                    );
                    return;
                }

                await this.cargarResumen();

                const monto = tipo === 'abono' ? arriendo.monto_abono : arriendo.monto_saldo;
                const concepto = tipo === 'abono' ? 'la reserva / abono' : 'el saldo restante del evento';
                const texto = `Hola ${arriendo.cliente_nombre}, te envío el link de pago de Mercado Pago por ${concepto} de tu arriendo (${this.formatoFecha(arriendo.fecha_evento)} a las ${arriendo.hora_inicio} hrs).\nMonto: ${this.formatoCLP(monto)}\nLink: ${data.init_point}`;

                try {
                    await navigator.clipboard.writeText(texto);
                    this.mostrarNotificacion(
                        'Link de Mercado Pago copiado',
                        `Listo para enviar por WhatsApp (${this.formatoCLP(monto)}).`
                    );
                } catch (e) {
                    prompt('Copia el mensaje con el link de pago:', texto);
                }
            } finally {
                this.cargando = false;
            }
        },

        async confirmarPago(arriendo, tipo, metodo) {
            this.cargando = true;
            try {
                const res = await fetch(`/arriendos/${arriendo.id}/confirmar-pago`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify({ tipo, metodo }),
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    this.confirmandoPagoId = null;
                    await this.cargarResumen();
                    this.mostrarNotificacion('Pago registrado', data.message);
                } else {
                    this.mostrarNotificacion('Error', data.message || 'No se pudo registrar el pago.', 'error');
                }
            } finally {
                this.cargando = false;
            }
        },

        editarArriendo(arriendo) {
            this.editandoArriendoId = arriendo.id;
            this.formArriendo = {
                cliente_nombre: arriendo.cliente_nombre,
                cliente_telefono: arriendo.cliente_telefono,
                fecha_evento: arriendo.fecha_evento,
                hora_inicio: arriendo.hora_inicio,
                direccion: arriendo.direccion,
                equipo: arriendo.equipo || 'pack',
                precio_total: arriendo.precio_total,
                monto_abono: arriendo.monto_abono,
                abono_pagado: arriendo.abono_pagado,
                metodo_pago_abono: arriendo.metodo_pago_abono || 'bancochile',
                notas: arriendo.notas || '',
            };
            this.modoRegistro = 'arriendo';
            this.tab = 'registrar';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        cancelarEdicionArriendo() {
            this.editandoArriendoId = null;
            this.formArriendo = {
                cliente_nombre: '',
                cliente_telefono: '',
                fecha_evento: new Date().toISOString().slice(0, 10),
                hora_inicio: '15:00',
                direccion: '',
                equipo: 'pack',
                precio_total: 50000,
                monto_abono: this.configuracion?.monto_reserva_defecto ?? 10000,
                abono_pagado: false,
                metodo_pago_abono: 'bancochile',
                notas: '',
            };
        },

        async guardarArriendo() {
            this.cargando = true;
            try {
                const esEdicion = Boolean(this.editandoArriendoId);
                const url = esEdicion ? `/arriendos/${this.editandoArriendoId}` : '/arriendos';
                const method = esEdicion ? 'PUT' : 'POST';

                const payload = {
                    ...this.formArriendo,
                    precio_total: this.parseCLP(this.formArriendo.precio_total),
                    monto_abono: this.parseCLP(this.formArriendo.monto_abono),
                };

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (res.ok && data.ok) {
                    await this.cargarResumen();
                    this.cancelarEdicionArriendo();
                    this.tab = 'inicio';
                    this.mostrarNotificacion(esEdicion ? 'Arriendo actualizado' : 'Arriendo guardado', data.message);
                } else {
                    this.mostrarNotificacion('Revisa los datos', data.message || 'Completa todos los campos requeridos.', 'error');
                }
            } finally {
                this.cargando = false;
            }
        },

        async eliminarArriendo(arriendo) {
            if (!confirm(`¿Eliminar el arriendo de ${arriendo.cliente_nombre}?`)) return;
            this.cargando = true;
            try {
                const res = await fetch(`/arriendos/${arriendo.id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                });
                if (res.ok) {
                    await this.cargarResumen();
                    this.mostrarNotificacion('Arriendo eliminado', `Se eliminó el registro de ${arriendo.cliente_nombre}.`);
                }
            } finally {
                this.cargando = false;
            }
        },

        editarGasto(gasto) {
            this.editandoGastoId = gasto.id;
            this.formGasto = {
                categoria: gasto.categoria,
                monto: gasto.monto,
                fecha: gasto.fecha,
                descripcion: gasto.descripcion || '',
            };
            this.modoRegistro = 'gasto';
            this.tab = 'registrar';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        cancelarEdicionGasto() {
            this.editandoGastoId = null;
            this.formGasto = {
                categoria: 'bencina',
                monto: '',
                fecha: new Date().toISOString().slice(0, 10),
                descripcion: '',
            };
        },

        async guardarGasto() {
            this.cargando = true;
            try {
                const esEdicion = Boolean(this.editandoGastoId);
                const url = esEdicion ? `/gastos/${this.editandoGastoId}` : '/gastos';
                const method = esEdicion ? 'PUT' : 'POST';

                const payload = {
                    ...this.formGasto,
                    monto: this.parseCLP(this.formGasto.monto),
                };

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    await this.cargarResumen();
                    this.cancelarEdicionGasto();
                    this.mostrarNotificacion(esEdicion ? 'Gasto actualizado' : 'Gasto registrado', data.message);
                } else {
                    this.mostrarNotificacion('Revisa los datos', data.message || 'Completa los campos del gasto.', 'error');
                }
            } finally {
                this.cargando = false;
            }
        },

        async eliminarGasto(gasto) {
            if (!confirm('¿Eliminar este gasto?')) return;
            this.cargando = true;
            try {
                const res = await fetch(`/gastos/${gasto.id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                });
                if (res.ok) {
                    await this.cargarResumen();
                    this.mostrarNotificacion('Gasto eliminado', 'Se actualizó el balance.');
                }
            } finally {
                this.cargando = false;
            }
        },

        async guardarConfiguracion() {
            this.cargando = true;
            try {
                const payload = {
                    ...this.formConfig,
                    inversion_inicial: this.parseCLP(this.formConfig.inversion_inicial),
                    monto_reserva_defecto: this.parseCLP(this.formConfig.monto_reserva_defecto),
                };

                const res = await fetch('/configuracion', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    await this.cargarResumen();
                    this.mostrarNotificacion('Configuración guardada', data.message);
                } else {
                    this.mostrarNotificacion('Revisa los datos', data.message || 'No se pudo guardar la configuración.', 'error');
                }
            } finally {
                this.cargando = false;
            }
        },

        editarJuego(juego) {
            this.editandoJuegoId = juego.id;
            this.formJuego = {
                nombre: juego.nombre,
                tipo_equipo: juego.tipo_equipo,
                precio_base: juego.precio_base,
                activo: Boolean(juego.activo),
            };
        },

        cancelarEdicionJuego() {
            this.editandoJuegoId = null;
            this.formJuego = {
                nombre: '',
                tipo_equipo: 'pack',
                precio_base: '',
                activo: true,
            };
        },

        async guardarJuego() {
            this.cargando = true;
            try {
                const esEdicion = Boolean(this.editandoJuegoId);
                const url = esEdicion ? `/juegos/${this.editandoJuegoId}` : '/juegos';
                const method = esEdicion ? 'PUT' : 'POST';

                const payload = {
                    ...this.formJuego,
                    precio_base: this.parseCLP(this.formJuego.precio_base),
                };

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    await this.cargarResumen();
                    this.cancelarEdicionJuego();
                    this.mostrarNotificacion(esEdicion ? 'Juego actualizado' : 'Juego agregado', data.message);
                } else {
                    this.mostrarNotificacion('Revisa los datos', data.message || 'No se pudo guardar el juego.', 'error');
                }
            } finally {
                this.cargando = false;
            }
        },

        async toggleJuego(juego) {
            this.cargando = true;
            try {
                const res = await fetch(`/juegos/${juego.id}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    await this.cargarResumen();
                    this.mostrarNotificacion('Catálogo actualizado', data.message);
                }
            } finally {
                this.cargando = false;
            }
        },

        async eliminarJuego(juego) {
            if (!confirm(`¿Eliminar "${juego.nombre}" del catálogo?`)) return;
            this.cargando = true;
            try {
                const res = await fetch(`/juegos/${juego.id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                });
                if (res.ok) {
                    await this.cargarResumen();
                    this.mostrarNotificacion('Juego eliminado', 'Se actualizó el catálogo.');
                }
            } finally {
                this.cargando = false;
            }
        },
    }));
});
</script>

<div id="ia-widget" class="fixed bottom-24 lg:bottom-6 right-4 lg:right-6 z-50">
    <!-- Barra compacta minimizada -->
    <div
        id="ia-minimized-bar"
        class="fixed bottom-20 left-3 right-3 z-50 mb-0 hidden flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-white px-3.5 py-2.5 shadow-lg lg:static lg:mb-2"
    >
        <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-rose-600"></span>
            <span class="text-xs font-semibold text-[#111827]">Asistente IA</span>
        </div>
        <div class="flex items-center gap-1.5">
            <button
                type="button"
                id="ia-restore"
                class="rounded-lg bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-100"
            >
                Restaurar
            </button>
            <button
                type="button"
                id="ia-min-close"
                aria-label="Cerrar asistente"
                class="rounded-lg px-1.5 py-1 text-sm leading-none text-[#6B7280] hover:bg-rose-50 hover:text-[#111827]"
            >
                &times;
            </button>
        </div>
    </div>

    <section
        id="ia-box"
        aria-label="Asistente virtual"
        class="fixed inset-0 z-50 m-0 hidden h-[100dvh] w-full max-w-none flex flex-col overflow-hidden rounded-none border border-rose-200 bg-white shadow-2xl lg:static lg:inset-auto lg:z-auto lg:mb-3 lg:h-auto lg:w-[calc(100vw-2rem)] lg:max-w-sm lg:max-h-[calc(100dvh-7.5rem)] lg:rounded-2xl"
    >
        <div class="flex items-center justify-between bg-rose-600 px-4 py-3 text-white shrink-0">
            <span class="text-sm font-semibold">Asistente IA · Arriendos</span>
            <div class="flex items-center gap-1">
                <button
                    type="button"
                    id="ia-clear"
                    title="Limpiar conversación"
                    aria-label="Limpiar conversación"
                    class="rounded-lg p-1.5 text-white/80 hover:bg-rose-700 hover:text-white transition"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </button>
                <button
                    type="button"
                    id="ia-minimize"
                    title="Minimizar chat"
                    aria-label="Minimizar chat"
                    class="rounded-lg px-2 py-1 text-base font-bold leading-none text-white/80 hover:bg-rose-700 hover:text-white transition"
                >
                    &mdash;
                </button>
                <button
                    type="button"
                    id="ia-close"
                    title="Cerrar chat"
                    aria-label="Cerrar chat"
                    class="rounded-lg px-1.5 py-0.5 text-xl leading-none text-white/80 hover:bg-rose-700 hover:text-white transition"
                >
                    &times;
                </button>
            </div>
        </div>

        <div
            id="ia-messages"
            role="log"
            aria-live="polite"
            style="overscroll-behavior: contain;"
            class="flex h-0 min-h-0 flex-1 flex-col gap-2.5 overflow-y-auto overscroll-contain bg-[#FFF5F8] p-3 text-sm lg:h-72 lg:max-h-[360px] lg:flex-none"
        ></div>

        <!-- Opciones rápidas (chips) -->
        <div id="ia-chips" class="no-scrollbar flex items-center gap-1.5 overflow-x-auto border-t border-rose-100 bg-[#FFF5F8] px-3 py-2 shrink-0">
            <button type="button" data-prompt="¿Cuáles son mis arriendos próximos?" class="ia-chip shrink-0 rounded-full border border-rose-200 bg-[#FFF5F8] px-2.5 py-1 text-[11px] font-semibold text-[#111827] hover:bg-rose-50 transition">
                Arriendos próximos
            </button>
            <button type="button" data-prompt="Revisa la disponibilidad para este fin de semana" class="ia-chip shrink-0 rounded-full border border-rose-200 bg-[#FFF5F8] px-2.5 py-1 text-[11px] font-semibold text-[#111827] hover:bg-rose-50 transition">
                Disponibilidad finde
            </button>
            <button type="button" data-prompt="Dame mis datos de transferencia de Banco de Chile" class="ia-chip shrink-0 rounded-full border border-rose-200 bg-[#FFF5F8] px-2.5 py-1 text-[11px] font-semibold text-[#111827] hover:bg-rose-50 transition">
                Datos de transferencia
            </button>
            <button type="button" data-prompt="Dame un resumen de ingresos y gastos de este mes" class="ia-chip shrink-0 rounded-full border border-rose-200 bg-[#FFF5F8] px-2.5 py-1 text-[11px] font-semibold text-[#111827] hover:bg-rose-50 transition">
                Resumen del mes
            </button>
            <button type="button" data-prompt="Redacta un mensaje cordial para enviar por WhatsApp a un cliente con los datos de pago" class="ia-chip shrink-0 rounded-full border border-rose-200 bg-[#FFF5F8] px-2.5 py-1 text-[11px] font-semibold text-[#111827] hover:bg-rose-50 transition">
                Redactar WhatsApp
            </button>
        </div>

        <form id="ia-form" class="flex gap-2 border-t border-rose-100 bg-white p-2 shrink-0">
            <input
                id="ia-input"
                type="text"
                maxlength="1000"
                placeholder="Escribe tu consulta..."
                aria-label="Escribe tu consulta"
                required
                class="min-w-0 flex-1 rounded-xl border border-rose-200 bg-[#FFF5F8] px-3 py-2 text-sm focus:border-rose-500 focus:outline-none"
            >
            <button
                type="submit"
                id="ia-btn"
                class="rounded-xl bg-rose-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-rose-700 disabled:opacity-50"
            >
                Enviar
            </button>
        </form>
    </section>

    <button
        type="button"
        id="ia-toggle"
        aria-label="Abrir asistente virtual"
        aria-controls="ia-box"
        aria-expanded="false"
        class="ml-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-600 text-white shadow-lg transition hover:bg-rose-700"
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-5l-5 5v-5z" />
        </svg>
    </button>
</div>

<script>
(() => {
    const STORAGE_KEY = 'ia_chat_history_v1';
    const WELCOME_MSG = '¡Hola! Pregúntame por tus juegos y arriendos, o pídeme redactar un mensaje para WhatsApp.';

    const panel = document.getElementById('ia-box');
    const minimizedBar = document.getElementById('ia-minimized-bar');
    const toggle = document.getElementById('ia-toggle');
    const minimizeBtn = document.getElementById('ia-minimize');
    const restoreBtn = document.getElementById('ia-restore');
    const minCloseBtn = document.getElementById('ia-min-close');
    const clearBtn = document.getElementById('ia-clear');
    const close = document.getElementById('ia-close');
    const messages = document.getElementById('ia-messages');
    const form = document.getElementById('ia-form');
    const input = document.getElementById('ia-input');
    const sendButton = document.getElementById('ia-btn');
    const chips = document.querySelectorAll('.ia-chip');

    let history = [];

    const scrollToBottom = () => {
        messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });
    };

    const syncBodyScrollLock = (isOpen) => {
        if (isOpen && window.innerWidth < 1024) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    };

    const saveHistory = () => {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
        } catch (e) {}
    };

    const renderBubble = (text, isUser = false, isError = false, withCopy = false) => {
        const wrapper = document.createElement('div');
        wrapper.className = isUser
            ? 'ml-8 self-end max-w-[85%] whitespace-pre-line break-words rounded-xl rounded-tr-none bg-rose-600 p-2.5 text-white'
            : `mr-6 self-start max-w-[90%] whitespace-pre-line break-words rounded-xl rounded-tl-none p-2.5 ${isError ? 'bg-red-100 text-red-700' : 'bg-rose-50 text-gray-800 border border-rose-100'}`;

        const content = document.createElement('div');
        content.textContent = text;
        wrapper.appendChild(content);

        if (withCopy && !isUser && !isError) {
            const footer = document.createElement('div');
            footer.className = 'mt-1.5 flex justify-end';

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2 py-0.5 text-[11px] font-semibold text-[#6B7280] hover:text-rose-700 transition';
            copyBtn.textContent = 'Copiar';
            copyBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(text);
                    copyBtn.textContent = 'Copiado';
                    copyBtn.classList.add('text-[#059669]', 'border-emerald-200');
                    setTimeout(() => {
                        copyBtn.textContent = 'Copiar';
                        copyBtn.classList.remove('text-[#059669]', 'border-emerald-200');
                    }, 1800);
                } catch (e) {
                    prompt('Copia la respuesta:', text);
                }
            });

            footer.appendChild(copyBtn);
            wrapper.appendChild(footer);
        }

        messages.appendChild(wrapper);
        scrollToBottom();
        return wrapper;
    };

    const addMessage = (text, isUser = false, isError = false, persist = true) => {
        const withCopy = !isUser && !isError;
        const el = renderBubble(text, isUser, isError, withCopy);
        if (persist && !isError) {
            history.push({ text, isUser });
            saveHistory();
        }
        return el;
    };

    const renderTypingIndicator = () => {
        const wrapper = document.createElement('div');
        wrapper.className = 'mr-8 self-start flex items-center gap-2 rounded-xl rounded-tl-none border border-rose-100 bg-rose-50 px-3 py-2 text-xs font-medium text-[#6B7280]';
        wrapper.innerHTML = `
            <span class="flex gap-1">
                <span class="h-1.5 w-1.5 rounded-full bg-rose-500 animate-bounce [animation-delay:-0.2s]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-rose-500 animate-bounce [animation-delay:-0.1s]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-rose-500 animate-bounce"></span>
            </span>
            <span>Escribiendo...</span>
        `;
        messages.appendChild(wrapper);
        scrollToBottom();
        return wrapper;
    };

    const loadHistory = () => {
        messages.innerHTML = '';
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            history = raw ? JSON.parse(raw) : [];
        } catch (e) {
            history = [];
        }
        if (!Array.isArray(history) || history.length === 0) {
            history = [];
            renderBubble(WELCOME_MSG, false, false, false);
        } else {
            history.forEach((m) => renderBubble(m.text, Boolean(m.isUser), false, !m.isUser));
        }
    };

    const setState = (state, pushHistory = true) => {
        // state: 'closed' | 'open' | 'minimized'
        const wasOpen = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden', state !== 'open');
        minimizedBar.classList.toggle('hidden', state !== 'minimized');
        toggle.classList.toggle('hidden', state !== 'closed');
        toggle.setAttribute('aria-expanded', String(state === 'open'));
        syncBodyScrollLock(state === 'open');
        if (state === 'open') {
            if (pushHistory && !wasOpen) {
                window.history.pushState({ iaChat: true }, '');
            }
            scrollToBottom();
            setTimeout(() => input.focus(), 50);
        }
    };

    window.__iaChat = {
        isOpen: () => !panel.classList.contains('hidden'),
        close: () => setState('closed', false),
    };

    loadHistory();

    toggle.addEventListener('click', () => {
        const isClosed = panel.classList.contains('hidden');
        setState(isClosed ? 'open' : 'closed');
    });
    minimizeBtn.addEventListener('click', () => setState('minimized'));
    restoreBtn.addEventListener('click', () => setState('open'));
    close.addEventListener('click', () => setState('closed'));
    minCloseBtn.addEventListener('click', () => setState('closed'));

    clearBtn.addEventListener('click', () => {
        history = [];
        sessionStorage.removeItem(STORAGE_KEY);
        loadHistory();
    });

    window.addEventListener('resize', () => {
        syncBodyScrollLock(!panel.classList.contains('hidden'));
    });

    const enviarMensaje = async (mensaje) => {
        if (!mensaje) return;

        addMessage(mensaje, true, false, true);
        input.value = '';
        input.disabled = true;
        sendButton.disabled = true;
        const esperando = renderTypingIndicator();

        try {
            const response = await fetch(@json(route('asistente.chat')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ mensaje }),
            });
            const data = await response.json();
            esperando.remove();

            if (!response.ok) {
                throw new Error(data.reply || data.message || 'No se pudo completar la consulta.');
            }
            if (typeof data.reply !== 'string' || !data.reply.trim()) {
                throw new Error('El asistente no devolvió una respuesta válida.');
            }

            addMessage(data.reply, false, false, true);
        } catch (error) {
            esperando.remove();
            addMessage(error.message || 'Error de conexión con el asistente.', false, true, false);
        } finally {
            input.disabled = false;
            sendButton.disabled = false;
            input.focus();
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        await enviarMensaje(input.value.trim());
    });

    chips.forEach((chip) => {
        chip.addEventListener('click', async () => {
            const promptText = chip.getAttribute('data-prompt');
            if (promptText && !sendButton.disabled) {
                await enviarMensaje(promptText);
            }
        });
    });
})();
</script>

@endsection
