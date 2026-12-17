@extends('layouts.triumphus')
@section('title', 'Partidas')
@section('content')
<a href="{{ route('admin.championships.edit', $c) }}" class="text-[#a29587]">← {{ $c->name }}</a>
<h1 class="text-5xl font-black italic uppercase mb-6">Partidas</h1>
@include('partials.errors')
@if($c->teams->count() < 2)<p class="border border-dashed border-[#4a2620] rounded-xl p-6 text-[#a29587] mb-6">Cadastre ao menos duas equipes para agendar partidas.</p>
@else
<form method="POST" action="{{ route('admin.championships.games.store', $c) }}" class="grid md:grid-cols-5 gap-3 mb-8 items-end">@csrf
  <label>Mandante<select name="home_team_id" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">@foreach($c->teams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></label>
  <label>Visitante<select name="away_team_id" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">@foreach($c->teams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></label>
  <label>Data e hora<input type="datetime-local" name="scheduled_at" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Local<input name="venue" maxlength="120" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3">Agendar</button></form>@endif
@forelse($games as $g)
  <div class="flex items-center justify-between border border-[#4a2620] rounded-xl p-3 mb-2">
    <span>@if($g->round)<span class="text-[#a29587] text-sm">Fase {{ $g->round }} · </span>@endif{{ $g->home?->name ?? 'A definir' }} × {{ $g->away?->name ?? 'A definir' }}
      <span class="text-[#a29587] text-sm">· {{ $g->status }}@if($g->status === 'finished') · {{ $g->home_score }} × {{ $g->away_score }}@endif</span></span>
    <div class="flex gap-4"><a class="text-[#f2536d]" href="{{ route('admin.games.edit', $g) }}">Gerenciar</a>
      <form method="POST" action="{{ route('admin.games.destroy', $g) }}" onsubmit="return confirm('Excluir partida?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form></div></div>
@empty<p class="border border-dashed border-[#4a2620] rounded-xl p-8 text-center text-[#a29587]">Nenhuma partida cadastrada.</p>@endforelse
@endsection
