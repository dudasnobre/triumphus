@extends('layouts.triumphus')
@section('title', 'Acesso restrito')
@section('content')
<div class="mx-auto max-w-xl pt-10 text-center">
  <p class="text-7xl font-black italic text-[#f2536d]">403</p>
  <h1 class="mt-3 text-3xl font-black uppercase italic">Área do administrador</h1>
  <p class="mt-3 text-[#a29587]">
    @if(auth()->check() && ! auth()->user()->isAdmin())
      Sua conta é de torcedor (somente consulta) e não pode cadastrar ou editar times, jogadores e jogos. Peça acesso a um administrador.
    @else
      {{ $exception->getMessage() ?: 'Você não tem permissão para acessar esta área.' }}
    @endif
  </p>
  <div class="mt-6 flex justify-center gap-3"><a href="{{ route('home') }}" class="lime-button">Voltar ao início</a>@auth<a href="{{ route('account.dashboard') }}" class="dark-button">Meu painel</a>@endauth</div>
</div>
@endsection
