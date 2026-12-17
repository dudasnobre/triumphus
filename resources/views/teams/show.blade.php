@extends('layouts.triumphus')
@section('title', $team->name)
@section('content')
@php($color = $team->color ?: '#890620')
<a href="{{ route('teams.index') }}" class="text-sm text-[#a29587] hover:text-white">← Times &amp; elencos</a>
<header class="relative mt-3 overflow-hidden rounded-[2rem] border border-[#4a2620] p-6 md:p-10" style="background: linear-gradient(135deg, {{ $color }}66, #000 70%)">
  <div class="flex flex-wrap items-center gap-6">
    @if($team->shield_path)<img src="{{ asset('storage/'.$team->shield_path) }}" alt="Escudo do {{ $team->name }}" class="h-24 w-24 rounded-2xl bg-black/40 object-contain p-2">@else<span class="flex h-24 w-24 items-center justify-center rounded-2xl border-2 bg-black text-3xl font-black" style="border-color: {{ $color }}">{{ $team->acronym ?: mb_substr($team->name, 0, 3) }}</span>@endif
    <div class="min-w-0 flex-1"><p class="text-xs font-bold uppercase tracking-widest text-[#f2536d]">{{ \App\Support\Modality::label($team->sport, $team->gender) }}{{ $team->category ? ' · '.$team->category : '' }}</p>
      <h1 class="text-4xl font-black uppercase italic leading-none md:text-6xl">{{ $team->name }}</h1>
      <p class="mt-2 text-sm text-[#a29587]">@if($team->coach)Técnico: <b class="text-white">{{ $team->coach }}</b> · @endif{{ $players->count() }} jogador(es) · {{ $followers }} seguidor(es)@if($team->championship) · {{ $team->championship->name }}@endif</p></div>
    @auth
      <form method="POST" action="{{ route('teams.follow', $team) }}">@csrf<button class="{{ $following ? 'dark-button' : 'lime-button' }}">{{ $following ? '✓ Seguindo' : '+ Seguir time' }}</button></form>
    @else
      <a href="{{ route('login') }}" class="lime-button">Entre para seguir</a>
    @endauth
  </div>
</header>

<h2 class="mb-4 mt-12 text-3xl font-black uppercase italic">Elenco</h2>
@if($players->isEmpty())<div class="rounded-3xl border border-dashed border-[#4a2620] p-10 text-center text-[#a29587]">O elenco deste time ainda não foi cadastrado.</div>
@else<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@foreach($players as $p)<x-player-card :player="$p" />@endforeach</div>@endif

<h2 class="mb-4 mt-12 text-3xl font-black uppercase italic">Jogos</h2>
<div class="surface-card divide-y divide-[#4a2620]">
@forelse($games as $g)
  <a href="{{ route('games.show', $g) }}" class="flex items-center justify-between gap-3 p-4 hover:bg-[#3d0b07]"><span class="font-bold">{{ $g->home?->name }} <span class="text-[#f2536d]">×</span> {{ $g->away?->name }}</span>
    <span class="text-sm text-[#a29587]">@if($g->status === 'finished')<b class="text-xl text-white">{{ $g->home_score }} × {{ $g->away_score }}</b>@elseif($g->status === 'live')<b class="text-[#f2536d]">AO VIVO</b>@else{{ $g->scheduled_at?->format('d/m · H:i') ?? 'A definir' }}@endif</span></a>
@empty<p class="p-8 text-center text-[#a29587]">Nenhum jogo deste time por enquanto.</p>@endforelse</div>
@endsection
