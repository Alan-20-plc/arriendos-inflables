@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto min-h-screen bg-[#FAF7F8] border-x border-rose-100 flex flex-col justify-center px-5 py-8">
    <div class="bg-white rounded-2xl border border-rose-100 shadow-[0_1px_2px_rgba(0,0,0,0.04)] p-6 space-y-5">
        <div class="space-y-1.5">
            <h1 class="text-lg font-bold text-[#111827]">Nueva contraseña</h1>
            <p class="text-xs text-[#6B7280]">Al guardar tu nueva contraseña, tu cuenta quedará desbloqueada automáticamente.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-3 space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="text-xs font-medium text-rose-700">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="space-y-1">
                <label for="email" class="block text-xs font-semibold text-[#111827]">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <div class="space-y-1">
                <label for="password" class="block text-xs font-semibold text-[#111827]">Nueva contraseña (mínimo 8 caracteres)</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <div class="space-y-1">
                <label for="password_confirmation" class="block text-xs font-semibold text-[#111827]">Confirmar nueva contraseña</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 bg-[#FAF7F8] text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-rose-500"
                >
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span>Guardar contraseña y desbloquear</span>
            </button>
        </form>
    </div>
</div>
@endsection
