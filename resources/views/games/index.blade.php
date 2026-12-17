@extends('layouts.triumphus')
@section('title', 'Jogos')
@section('content')
<div class="mb-7"><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Agenda e resultados</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-6xl">Jogos</h1></div>
@include('partials.modality-tabs')
<div class="surface-card overflow-hidden">
@forelse($games as $game)
  <a href="{{ route('games.show', $game) }}" class="grid grid-cols-[1fr_auto] items-center gap-4 border-b border-[#4a2620] px-5 py-5 last:border-0 hover:bg-white/[0.02] sm:grid-cols-[180px_1fr_auto]">
    <span class="text-xs text-[#a29587]">{{ $game->championship?->name }} <span class="block text-[10px] uppercase tracking-wider text-[#8a7e72]">{{ \App\Support\Modality::label($game->championship?->sport, $game->championship?->gender) }}</span></span>
    <div class="hidden text-center sm:block"><span class="font-bold">{{ $game->home->name }}</span><span class="mx-3 text-[#8a7e72]">×</span><span class="font-bold">{{ $game->away->name }}</span></div>
    <div class="text-right"><span class="block font-black {{ $game->status === 'live' ? 'text-red-400' : 'text-[#f2536d]' }}">{{ $game->status === 'finished' ? $game->home_score.' × '.$game->away_score : ($game->status === 'live' ? 'AO VIVO '.$game->home_score.' × '.$game->away_score : $game->scheduled_at?->format('d/m · H:i')) }}</span><span class="text-xs text-[#8a7e72]">{{ $game->venue ?: 'Local a confirmar' }}</span></div>
  </a>
@empty
  <p class="px-5 py-14 text-center text-[#a29587]">Nenhuma partida nesta modalidade ainda.</p>
@endforelse
</div>
@endsection
