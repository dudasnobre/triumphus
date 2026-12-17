@extends('layouts.triumphus')
@section('title', 'Criar conta')
@section('content')
<div class="mx-auto max-w-md pt-4 md:pt-8">
  <div class="surface-card overflow-hidden">
    <div class="border-b border-[#4a2620] px-7 py-6">
      <p class="text-xs font-black uppercase tracking-[0.28em] text-[#f2536d]">Nova conta</p>
      <h1 class="mt-2 text-3xl font-black uppercase italic">Entre no jogo</h1>
      <p class="mt-2 text-sm text-[#a29587]">Cadastre-se para acompanhar e votar nas partidas.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="space-y-5 px-7 py-7">
      @csrf
      <div><label for="name" class="mb-2 block text-sm font-bold">Nome completo</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white focus:border-[#f2536d] focus:ring-[#f2536d]">@error('name')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror</div>
      <div><label for="email" class="mb-2 block text-sm font-bold">E-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white focus:border-[#f2536d] focus:ring-[#f2536d]">@error('email')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror</div>
      <div><label for="password" class="mb-2 block text-sm font-bold">Senha</label><input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white focus:border-[#f2536d] focus:ring-[#f2536d]">@error('password')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror</div>
      <div><label for="password_confirmation" class="mb-2 block text-sm font-bold">Confirmar senha</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-xl border-[#5c3a33] bg-[#000000] px-4 py-3 text-white focus:border-[#f2536d] focus:ring-[#f2536d]"></div>
      <button type="submit" class="lime-button w-full">Criar minha conta</button>
      <p class="text-center text-sm text-[#a29587]">Já possui conta? <a href="{{ route('login') }}" class="font-bold text-[#f2536d]">Entrar</a></p>
    </form>
  </div>
</div>
@endsection
