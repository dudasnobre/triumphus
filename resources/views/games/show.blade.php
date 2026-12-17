@extends('layouts.triumphus')
@section('title', $game->home?->name.' × '.$game->away?->name)
@section('content')
<div class="text-center border border-[#4a2620] rounded-2xl p-8">
  @if($game->status === 'live')<p class="text-[#f2536d] font-bold">● AO VIVO</p>@endif
  <p class="text-4xl font-black uppercase">{{ $game->home?->name }} <span class="text-[#f2536d] italic text-7xl mx-4">{{ $game->home_score ?? '–' }} × {{ $game->away_score ?? '–' }}</span> {{ $game->away?->name }}</p>
  <div data-qr="{{ route('games.show', $game) }}" role="img" aria-label="QR Code desta partida" class="mx-auto mt-6 h-28 w-28 overflow-hidden rounded-lg bg-white p-1"></div>
</div>

<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Eventos</h2>
@forelse($game->events->sortBy('minute') as $e)
  <p class="border-b border-[#4a2620] py-2"><b class="text-[#f2536d]">{{ $e->minute }}'</b> {{ ['goal' => 'Gol', 'yellow' => 'Cartão amarelo', 'red' => 'Cartão vermelho'][$e->type] }} · {{ $e->player?->name }}</p>
@empty
  <p class="text-[#a29587]">Nenhum evento registrado.</p>
@endforelse

<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Craque da partida</h2>
@if(in_array($game->status, ['live', 'finished']))
  @auth
    <form method="POST" action="{{ route('games.vote', $game) }}" class="flex flex-wrap gap-3">@csrf
      <select name="player_id" required class="bg-black border border-[#4a2620] rounded-lg p-3">
        <option value="">Escolha o atleta</option>
        @foreach([$game->home, $game->away] as $t) @if($t)<optgroup label="{{ $t->name }}">@foreach($t->players as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</optgroup>@endif @endforeach
      </select>
      <button class="rounded-full bg-[#890620] text-white font-bold px-5">Votar</button>
    </form>
    @error('player_id')<p class="text-red-400 mt-2">{{ $message }}</p>@enderror
  @else
    <p class="text-[#a29587]"><a class="text-[#f2536d]" href="{{ route('login') }}">Entre</a> para votar.</p>
  @endauth
  @foreach($votes as $v)<p class="mt-2">{{ \App\Models\Player::find($v->player_id)?->name }} — <b class="text-[#f2536d]">{{ $v->total }}</b> voto(s)</p>@endforeach
@else
  <p class="text-[#a29587]">A votação abre quando a partida começa.</p>
@endif
@endsection
