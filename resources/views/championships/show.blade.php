@extends('layouts.triumphus')
@section('title', $c->name)
@section('content')
<h1 class="text-5xl font-black italic uppercase">{{ $c->name }}</h1>
<p class="text-[#a29587] mt-2">{{ $c->sport === 'futsal' ? 'Futsal' : 'Voleibol' }}</p>

<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Classificação</h2>
@if(count($standings) === 0)
  <p class="border border-dashed border-[#4a2620] rounded-xl p-6 text-[#a29587]">Nenhuma equipe cadastrada neste campeonato.</p>
@else
<div class="overflow-x-auto"><table class="w-full text-left">
  <thead class="text-[#a29587] text-sm"><tr><th class="p-2">#</th><th>Equipe</th><th>P</th><th>J</th><th>V</th><th>{{ $c->sport === 'futsal' ? 'SG' : 'Razão sets' }}</th></tr></thead>
  <tbody>@foreach($standings as $i => $r)
    <tr class="border-t border-[#4a2620]"><td class="p-2">{{ $i + 1 }}</td><td class="flex items-center gap-2 py-2">@if($r['team']->shield_path)<img src="{{ asset('storage/'.$r['team']->shield_path) }}" alt="" class="w-6 h-6 object-contain">@endif{{ $r['team']->name }}</td>
      <td class="font-black text-[#f2536d] text-xl">{{ $r['pts'] }}</td><td>{{ $r['j'] }}</td><td>{{ $r['v'] }}</td>
      <td>{{ $c->sport === 'futsal' ? $r['sg'] : (is_infinite($r['set_ratio']) ? '∞' : number_format($r['set_ratio'], 2, ',', '')) }}</td></tr>
  @endforeach</tbody></table></div>
<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Pontos por equipe</h2>
<div class="rounded-xl border border-[#4a2620] p-4"><canvas id="chart" data-url="{{ route('championships.chart', $c) }}" height="120"></canvas></div>
@endif

<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Partidas</h2>
@forelse($c->games->whereNotNull('home_team_id')->whereNotNull('away_team_id') as $g)
  <a href="{{ route('games.show', $g) }}" class="flex items-center justify-between border border-[#4a2620] rounded-xl p-4 mb-2 hover:border-[#f2536d]">
    <span>{{ $g->home->name }} × {{ $g->away->name }}</span>
    <span class="font-black text-[#f2536d] text-xl">{{ $g->status === 'finished' ? $g->home_score.' × '.$g->away_score : ($g->status === 'live' ? 'AO VIVO' : optional($g->scheduled_at)->format('d/m H:i')) }}</span>
  </a>
@empty
  <p class="border border-dashed border-[#4a2620] rounded-xl p-6 text-[#a29587]">Nenhuma partida cadastrada.</p>
@endforelse
@if($c->gallery->count())
<h2 class="text-3xl font-extrabold uppercase mt-10 mb-4">Galeria</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3">@foreach($c->gallery as $i)<img src="{{ asset('storage/'.$i->path) }}" alt="{{ $i->caption ?? 'Foto do campeonato' }}" loading="lazy" class="w-full aspect-square object-cover rounded-xl">@endforeach</div>
@endif
@endsection
