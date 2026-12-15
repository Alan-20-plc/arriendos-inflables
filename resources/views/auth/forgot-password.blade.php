@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto min-h-screen bg-[#FAF7F8] border-x border-rose-100 flex flex-col justify-center px-5 py-8">
    <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-6 space-y-5">
        <div class="space-y-1.5">
            <h1 class="text-lg font-bold text-[#111827]">Recuperar acceso</h1>
            <p class="text-xs text-[#6B7280] leading-relaxed">
                Ingresa el mismo correo electrónico con el que creaste tu cuenta. Te enviaremos un enlace para restablecer tu contraseña y desbloquear el acceso.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs font-medium text-[#059669]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-3 space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="text-xs font-medium text-rose-700">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div class="space-y-1">
                <label for="email" class="block text-xs font-semibold text-[#111827]">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', request('email')) }}"
                    required
                    autofocus
                    placeholder="tu@correo.cl"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <span>Enviar enlace de recuperación</span>
            </button>
        </form>

        <div class="pt-3 border-t border-rose-100 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#6B7280] hover:text-[#111827]">
                Volver al inicio de sesión
            </a>
        </div>
    </div>
</div>
@endsection
