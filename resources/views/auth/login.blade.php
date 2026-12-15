@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto min-h-screen bg-[#FAF7F8] border-x border-rose-100 flex flex-col justify-center px-5 py-8">
    <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-6 space-y-5">
        <div class="text-center space-y-1.5">
            <div class="w-11 h-11 mx-auto rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
            <h1 class="text-lg font-bold text-[#111827]">Gestión de Arriendos</h1>
            <p class="text-xs text-[#6B7280]">Ingresa con tu correo y contraseña para continuar.</p>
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

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div class="space-y-1">
                <label for="email" class="block text-xs font-semibold text-[#111827]">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="tu@correo.cl"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <div class="space-y-1">
                <label for="password" class="block text-xs font-semibold text-[#111827]">Contraseña</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 accent-rose-600 rounded">
                <span class="text-xs font-medium text-[#6B7280]">Mantener sesión iniciada</span>
            </label>

            <button
                type="submit"
                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                <span>Iniciar sesión</span>
            </button>
        </form>

        <div class="pt-3 border-t border-rose-100 text-center">
            <a
                href="{{ route('password.request', ['email' => old('email')]) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 hover:text-rose-700"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <span>Recuperar contraseña por correo</span>
            </a>
        </div>
    </div>
</div>
@endsection
