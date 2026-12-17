@extends('layouts.triumphus')
@section('title', 'Busca')
@section('content')
<h1 class="text-4xl font-black uppercase italic md:text-6xl">Buscar</h1>
<form method="GET" action="{{ route('search') }}" class="mb-8 mt-5 flex gap-3"><input name="q" value="{{ $q }}" autofocus placeholder="Time, jogador, apelido ou campeonato" class="min-w-0 flex-1 rounded-full border-[#5c3a33] bg-black px-5 py-3 text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]"><button class="lime-button">Buscar</button></form>
@if($found === null)
  <div class="surface-card p-10 text-center text-[#a29587]">Digite acima para procurar times, jogadores e campeonatos.</div>
@elseif($found['teams']->isEmpty() && $found['players']->isEmpty() && $found['championships']->isEmpty())
  <div class="surface-card p-10 text-center text-[#a29587]">Nada encontrado para “{{ $q }}”. Tente outro nome.</div>
@else
  @if($found['teams']->isNotEmpty())<h2 class="mb-3 text-2xl font-black uppercase italic">Times</h2><div class="mb-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">@foreach($found['teams'] as $t)<a href="{{ route('teams.show', $t) }}" class="surface-card p-4 hover:border-[#f2536d]"><b>{{ $t->name }}</b><p class="text-xs text-[#a29587]">{{ \App\Support\Modality::label($t->sport, $t->gender) }}</p></a>@endforeach</div>@endif
  @if($found['championships']->isNotEmpty())<h2 class="mb-3 text-2xl font-black uppercase italic">Campeonatos</h2><div class="mb-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">@foreach($found['championships'] as $c)<a href="{{ route('championships.show', $c) }}" class="surface-card p-4 hover:border-[#f2536d]"><b>{{ $c->name }}</b><p class="text-xs text-[#a29587]">{{ \App\Support\Modality::label($c->sport, $c->gender) }}</p></a>@endforeach</div>@endif
  @if($found['players']->isNotEmpty())<h2 class="mb-3 text-2xl font-black uppercase italic">Jogadores</h2><div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@foreach($found['players'] as $p)<x-player-card :player="$p" />@endforeach</div>@endif
@endif
@endsection
