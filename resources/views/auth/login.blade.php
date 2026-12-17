@extends('layouts.triumphus')
@section('title', 'Entrar')
@section('content')
<div class="mx-auto max-w-md pt-6 md:pt-12">
    <div class="surface-card overflow-hidden">
        <div class="border-b border-[#4a2620] px-7 py-6">
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#f2536d]">Área restrita</p>
            <h1 class="mt-2 text-3xl font-black uppercase italic text-white">Acesse sua conta</h1>
            <p class="mt-2 text-sm text-[#a29587]">Entre para acompanhar o campeonato ou gerenciar o painel.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5 px-7 py-7">
            @csrf

            @if (session('status'))
                <div class="rounded-xl border border-[#f2536d]/30 bg-[#f2536d]/10 px-4 py-3 text-sm text-[#ffb3bf]">{{ session('status') }}</div>
            @endif

            <div>
                <label for="email" class="mb-2 block text-sm font-bold text-[#f1ebe4]">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]">
                @error('email')<p class="mt-2 text-sm font-semibold text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-bold text-[#f1ebe4]">Senha</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]">
                @error('password')<p class="mt-2 text-sm font-semibold text-red-400">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-3 text-sm text-[#a29587]">
                <input type="checkbox" name="remember" class="rounded border-[#5c3a33] bg-[#000000] text-[#f2536d] focus:ring-[#f2536d]">
                Manter conectado
            </label>

            <button type="submit" class="lime-button w-full">Entrar no sistema</button>
        </form>
    </div>
</div>
@endsection
