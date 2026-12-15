<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Gestión de Arriendos</title>

    <!-- PWA & iOS Support -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#E11D48">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Arriendos">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-tap-highlight-color: transparent;
            background-color: #FAF7F8;
            color: #111827;
        }
        .safe-top {
            padding-top: max(0.875rem, env(safe-area-inset-top));
        }
        .safe-bottom {
            padding-bottom: max(0.75rem, env(safe-area-inset-bottom));
        }
    </style>
</head>
<body class="min-h-screen antialiased selection:bg-rose-100 selection:text-rose-900">
    @yield('content')

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
    @auth
<div id="ia-widget" class="fixed bottom-5 right-5 z-50">
    <div id="ia-box" class="hidden mb-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="bg-indigo-600 text-white px-4 py-3 flex justify-between items-center">
            <span class="font-semibold text-sm">Asistente IA - Arriendos</span>
            <button type="button" onclick="toggleIA()" class="text-white/80 hover:text-white text-lg leading-none">&times;</button>
        </div>

        <div id="ia-messages" class="p-3 h-72 overflow-y-auto space-y-2 text-sm bg-gray-50">
            <div class="bg-indigo-50 text-gray-800 p-2.5 rounded-xl rounded-tl-none">
                ¡Hola! Pregúntame por disponibilidad, arriendos registrados o pídeme redactar un mensaje de cobro para WhatsApp.
            </div>
        </div>

        <form id="ia-form" class="p-2 bg-white border-t border-gray-200 flex gap-2">
            <input id="ia-input" type="text" placeholder="Escribe tu consulta..." required
                class="flex-1 text-sm border border-gray-300 rounded-xl px-3 py-2 focus:outline-none focus:border-indigo-500">
            <button type="submit" id="ia-btn"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3.5 py-2 rounded-xl">
                Enviar
            </button>
        </form>
    </div>

    <button type="button" onclick="toggleIA()"
        class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
    </button>
</div>

<script>
function toggleIA() {
    document.getElementById('ia-box').classList.toggle('hidden');
}

document.getElementById('ia-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const input = document.getElementById('ia-input');
    const btn = document.getElementById('ia-btn');
    const box = document.getElementById('ia-messages');
    const mensaje = input.value.trim();
    if (!mensaje) return;

    box.innerHTML += `<div class="bg-indigo-600 text-white p-2.5 rounded-xl rounded-tr-none ml-8 whitespace-pre-line">${mensaje}</div>`;
    input.value = '';
    btn.disabled = true;
    box.scrollTop = box.scrollHeight;

    const loadingId = 'ia-load-' + Date.now();
    box.innerHTML += `<div id="${loadingId}" class="bg-gray-200 text-gray-600 p-2.5 rounded-xl rounded-tl-none mr-8 italic">Pensando...</div>`;
    box.scrollTop = box.scrollHeight;

    try {
        const res = await fetch("{{ route('asistente.chat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ mensaje })
        });
        const data = await res.json();
        document.getElementById(loadingId).remove();
        box.innerHTML += `<div class="bg-indigo-50 text-gray-800 p-2.5 rounded-xl rounded-tl-none mr-8 whitespace-pre-line">${data.reply}</div>`;
    } catch (err) {
        document.getElementById(loadingId).remove();
        box.innerHTML += `<div class="bg-red-100 text-red-700 p-2.5 rounded-xl mr-8">Error de conexión con el asistente.</div>`;
    } finally {
        btn.disabled = false;
        box.scrollTop = box.scrollHeight;
    }
});
</script>
@endauth
</body>
</html>
