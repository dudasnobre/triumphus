@extends('layouts.triumphus')
@section('title', 'Gerenciar partida')
@section('content')
@php($volei = $game->championship->sport === 'volei')
<a href="{{ route('admin.championships.games.index', $game->championship_id) }}" class="text-[#a29587]">← Partidas</a>
<h1 class="text-5xl font-black italic uppercase mb-6">{{ $game->home?->name ?? 'A definir' }} × {{ $game->away?->name ?? 'A definir' }}</h1>
@include('partials.errors')
<div class="grid md:grid-cols-2 gap-8">
<form method="POST" action="{{ route('admin.games.update', $game) }}" class="grid gap-4">@csrf @method('PUT')
  <h2 class="text-2xl font-extrabold uppercase">Resultado</h2>
  <label>Situação<select name="status" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">@foreach(['scheduled' => 'Agendada', 'live' => 'Ao vivo', 'finished' => 'Finalizada'] as $k => $v)<option value="{{ $k }}" @selected(old('status', $game->status) === $k)>{{ $v }}</option>@endforeach</select></label>
  <div class="grid grid-cols-2 gap-4">
    <label>{{ $volei ? 'Sets' : 'Gols' }} mandante<input type="number" name="home_score" min="0" max="99" value="{{ old('home_score', $game->home_score) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
    <label>{{ $volei ? 'Sets' : 'Gols' }} visitante<input type="number" name="away_score" min="0" max="99" value="{{ old('away_score', $game->away_score) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label></div>
  @if($volei)<fieldset><legend class="mb-2">Pontos de cada set (opcional, usado no desempate)</legend>
    @for($i = 0; $i < 5; $i++)<div class="flex gap-2 mb-2"><span class="w-12 pt-3">Set {{ $i + 1 }}</span>
      <input type="number" name="set_scores[{{ $i }}][0]" min="0" max="99" value="{{ old("set_scores.$i.0", $game->set_scores[$i][0] ?? '') }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">
      <input type="number" name="set_scores[{{ $i }}][1]" min="0" max="99" value="{{ old("set_scores.$i.1", $game->set_scores[$i][1] ?? '') }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></div>@endfor</fieldset>
  @elseif($game->events->where('type', 'goal')->count())<p class="text-[#a29587] text-sm">O placar acompanha os gols lançados nos eventos.</p>@endif
  <label>Data e hora<input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', optional($game->scheduled_at)->format('Y-m-d\TH:i')) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Local<input name="venue" value="{{ old('venue', $game->venue) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3 justify-self-start">Salvar partida</button></form>

<div><h2 class="text-2xl font-extrabold uppercase mb-4">Eventos</h2>
@if($game->home_team_id && $game->away_team_id)
<form method="POST" action="{{ route('admin.games.events.store', $game) }}" class="grid grid-cols-2 gap-3 mb-6">@csrf
  <label>Evento<select name="type" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"><option value="goal">{{ $volei ? 'Ponto de destaque' : 'Gol' }}</option><option value="yellow">Cartão amarelo</option><option value="red">Cartão vermelho</option></select></label>
  <label>Minuto<input type="number" name="minute" min="0" max="120" value="1" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Equipe<select name="team_id" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"><option value="{{ $game->home_team_id }}">{{ $game->home->name }}</option><option value="{{ $game->away_team_id }}">{{ $game->away->name }}</option></select></label>
  <label>Atleta<select name="player_id" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"><option value="">—</option>@foreach([$game->home, $game->away] as $t)<optgroup label="{{ $t->name }}">@foreach($t->players as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</optgroup>@endforeach</select></label>
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3 col-span-2 justify-self-start">Registrar evento</button></form>@endif
@forelse($game->events->sortBy('minute') as $e)
  <div class="flex justify-between border-b border-[#4a2620] py-2"><span><b class="text-[#f2536d]">{{ $e->minute }}'</b> {{ ['goal' => 'Gol', 'yellow' => 'Amarelo', 'red' => 'Vermelho'][$e->type] }} · {{ $e->player?->name ?? '—' }}</span>
    <form method="POST" action="{{ route('admin.events.destroy', $e) }}">@csrf @method('DELETE')<button class="text-red-400">Remover</button></form></div>
@empty<p class="text-[#a29587]">Nenhum evento registrado.</p>@endforelse</div></div>
@endsection
