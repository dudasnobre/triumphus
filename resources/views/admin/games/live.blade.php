@extends('layouts.triumphus')
@section('title', 'Mesa ao vivo')
@section('content')
<a href="{{ route('admin.games.edit', $game) }}" class="text-sm text-[#a29587]">← Editar partida</a>
<div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div><p class="text-xs font-black uppercase tracking-[0.24em] text-red-400">Mesa de controle</p><h1 class="mt-2 text-4xl font-black uppercase italic">{{ $game->home->name }} × {{ $game->away->name }}</h1></div>
  @if($game->status !== 'live')<form method="POST" action="{{ route('admin.games.live.start', $game) }}">@csrf<button class="lime-button">Iniciar partida</button></form>@else<span class="flex items-center gap-2 rounded-full border border-red-500/30 bg-[#f2536d]/10 px-4 py-2 text-xs font-black text-red-300"><span class="h-2 w-2 animate-pulse rounded-full bg-[#f2536d]"></span> AO VIVO</span>@endif
</div>

<div class="mt-7 grid gap-5 lg:grid-cols-[1fr_380px]">
  <div class="space-y-5">
    <section class="surface-card p-5 sm:p-7">
      <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-4 text-center">
        <div><p class="text-lg font-black uppercase">{{ $game->home->name }}</p></div>
        <div class="min-w-36 rounded-2xl border border-[#5c3a33] bg-[#000000] px-5 py-4"><div class="flex items-center justify-center gap-4 text-5xl font-black text-[#f2536d]"><span>{{ $game->home_score ?? 0 }}</span><span class="text-xl text-[#8a7e72]">×</span><span>{{ $game->away_score ?? 0 }}</span></div></div>
        <div><p class="text-lg font-black uppercase">{{ $game->away->name }}</p></div>
      </div>
      <div class="mt-6 grid grid-cols-2 gap-3">
        @foreach(['home' => $game->home->name, 'away' => $game->away->name] as $side => $name)
          <div class="grid grid-cols-2 gap-2"><form method="POST" action="{{ route('admin.games.live.score', $game) }}">@csrf<input type="hidden" name="side" value="{{ $side }}"><input type="hidden" name="delta" value="1"><button class="lime-button w-full">+1 Gol {{ $name }}</button></form><form method="POST" action="{{ route('admin.games.live.score', $game) }}">@csrf<input type="hidden" name="side" value="{{ $side }}"><input type="hidden" name="delta" value="-1"><button class="dark-button w-full">−1</button></form></div>
        @endforeach
      </div>
    </section>

    <section class="surface-card p-5">
      <h2 class="font-black uppercase italic">Registrar lance</h2>
      <form method="POST" action="{{ route('admin.games.events.store', $game) }}" class="mt-4 grid gap-3 sm:grid-cols-2">@csrf
        <label class="text-sm font-bold">Tipo<select name="type" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="goal">Gol</option><option value="assist">Assistência</option><option value="yellow">Cartão amarelo</option><option value="red">Cartão vermelho</option><option value="substitution">Substituição</option></select></label>
        <label class="text-sm font-bold">Minuto<input type="number" name="minute" min="0" max="120" value="{{ old('minute', $game->minute ?? 0) }}" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
        <label class="text-sm font-bold">Equipe<select name="team_id" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="{{ $game->home_team_id }}">{{ $game->home->name }}</option><option value="{{ $game->away_team_id }}">{{ $game->away->name }}</option></select></label>
        <label class="text-sm font-bold">Atleta<select name="player_id" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="">— Sem atleta —</option>@foreach([$game->home, $game->away] as $team)<optgroup label="{{ $team->name }}">@foreach($team->players as $player)<option value="{{ $player->id }}">{{ $player->number ? '#'.$player->number.' ' : '' }}{{ $player->name }}</option>@endforeach</optgroup>@endforeach</select></label>
        <label class="text-sm font-bold sm:col-span-2">Detalhe<input name="detail" maxlength="120" placeholder="Ex.: Gol de cabeça / entra o atleta 10" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
        <button class="lime-button sm:col-span-2 sm:justify-self-start">Registrar lance</button>
      </form>
    </section>
  </div>

  <aside class="space-y-5">
    <section class="surface-card p-5"><h2 class="font-black uppercase italic">Tempo da partida</h2><form method="POST" action="{{ route('admin.games.live.control', $game) }}" class="mt-4 space-y-3">@csrf
      <label class="block text-sm font-bold">Período<select name="period" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3">@foreach(['1º Tempo','Intervalo','2º Tempo','Prorrogação','Encerrado'] as $period)<option value="{{ $period }}" @selected(old('period', $game->period) === $period)>{{ $period }}</option>@endforeach</select></label>
      <label class="block text-sm font-bold">Minuto<input type="number" name="minute" min="0" max="120" value="{{ old('minute', $game->minute ?? 0) }}" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
      <button class="dark-button w-full">Atualizar tempo</button>
    </form></section>

    <section class="surface-card p-5"><h2 class="font-black uppercase italic">Lances</h2><div class="mt-4 space-y-3">@forelse($game->events->sortByDesc('minute') as $event)<div class="flex items-start justify-between border-b border-[#4a2620] pb-3"><p class="text-sm"><b class="text-[#f2536d]">{{ $event->minute }}'</b> {{ $event->player?->name ?: $event->team?->name ?: 'Lance' }}<br><span class="text-xs text-[#a29587]">{{ $event->detail ?: $event->type }}</span></p><form method="POST" action="{{ route('admin.events.destroy', $event) }}">@csrf @method('DELETE')<button class="text-xs text-red-400">Excluir</button></form></div>@empty<p class="text-sm text-[#a29587]">Nenhum lance registrado.</p>@endforelse</div></section>

    <form method="POST" action="{{ route('admin.games.live.finish', $game) }}" onsubmit="return confirm('Encerrar esta partida?')">@csrf<button class="lime-button w-full">Encerrar partida</button></form>
  </aside>
</div>
@endsection
