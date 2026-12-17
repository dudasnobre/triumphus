@extends('layouts.triumphus')
@section('title', 'Jogadores')
@section('content')
<div class="mb-6"><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Elencos</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-6xl">Cards de jogadores</h1></div>
@include('partials.modality-tabs')
<form method="GET" class="mb-6 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
  @if($mod)<input type="hidden" name="modalidade" value="{{ $mod }}">@endif
  <input name="q" value="{{ request('q') }}" placeholder="Buscar jogador ou apelido" class="rounded-xl border-[#5c3a33] bg-black text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]">
  <select name="time" class="rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Todos os times</option>@foreach($teams as $t)<option value="{{ $t->id }}" @selected((string) request('time') === (string) $t->id)>{{ $t->name }}</option>@endforeach</select>
  <button class="lime-button">Buscar</button>
</form>
@if($players->isEmpty())
  <div class="surface-card px-6 py-14 text-center"><p class="text-lg font-bold">Nenhum jogador encontrado</p><p class="mt-2 text-[#a29587]">Os cards aparecem aqui quando o administrador cadastra os jogadores dos times.</p></div>
@else
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@foreach($players as $p)<x-player-card :player="$p" />@endforeach</div>
  <div class="mt-6">{{ $players->links() }}</div>
@endif
@endsection
