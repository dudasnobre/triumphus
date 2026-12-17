@extends('layouts.triumphus')
@section('title', 'Jogos')
@section('content')
<a href="{{ route('admin.dashboard') }}" class="text-sm text-[#a29587] hover:text-white">← Painel</a>
<div class="mb-6 mt-2 flex flex-wrap items-end justify-between gap-4"><div><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Partidas</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-5xl">Jogos</h1></div>
  <label class="text-sm font-bold">Agendar jogo em:<select onchange="if(this.value) location = this.value" class="mt-1 block rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Escolha o campeonato</option>@foreach($championships as $c)<option value="{{ route('admin.championships.games.index', $c) }}">{{ $c->name }}</option>@endforeach</select></label></div>
@include('partials.modality-tabs')
<div class="mb-5 flex flex-wrap gap-2">@foreach(['' => 'Todos', 'live' => 'Ao vivo', 'scheduled' => 'Agendados', 'finished' => 'Encerrados'] as $k => $l)<a href="{{ route('admin.games.index', array_filter(['modalidade' => $mod, 'status' => $k])) }}" class="rounded-full border px-4 py-1.5 text-xs font-black uppercase tracking-wider {{ (request('status') ?: '') === $k ? 'border-[#890620] bg-[#890620] text-white' : 'border-[#4a2620] text-[#a29587] hover:text-white' }}">{{ $l }}</a>@endforeach</div>
<div class="surface-card overflow-hidden">
@forelse($games as $g)
  <div class="flex flex-col gap-3 border-b border-[#4a2620] p-4 last:border-0 md:flex-row md:items-center md:justify-between">
    <div><p class="font-black">{{ $g->home?->name ?? 'A definir' }} <span class="text-[#f2536d]">×</span> {{ $g->away?->name ?? 'A definir' }} @if($g->status !== 'scheduled')<span class="ml-2 text-xl italic">{{ $g->home_score ?? 0 }}–{{ $g->away_score ?? 0 }}</span>@endif</p>
      <p class="text-xs text-[#a29587]">{{ $g->championship?->name }} · {{ \App\Support\Modality::label($g->championship?->sport, $g->championship?->gender) }} · {{ $g->scheduled_at?->format('d/m/Y H:i') ?? 'sem data' }}</p></div>
    <div class="flex items-center gap-3 text-sm"><span class="rounded-full border px-3 py-0.5 text-[10px] font-black uppercase {{ $g->status === 'live' ? 'border-[#f2536d] text-[#f2536d]' : 'border-[#a29587]/50 text-[#a29587]' }}">{{ ['live' => 'Ao vivo', 'scheduled' => 'Agendado', 'finished' => 'Encerrado'][$g->status] ?? $g->status }}</span>
      <a class="font-bold text-[#f2536d]" href="{{ route('admin.games.live', $g) }}">Mesa ao vivo</a><a class="font-bold text-[#f2536d]" href="{{ route('admin.games.edit', $g) }}">Editar</a></div>
  </div>
@empty<p class="px-5 py-14 text-center text-[#a29587]">Nenhuma partida nesta seleção. Escolha um campeonato acima para agendar.</p>@endforelse
</div><div class="mt-5">{{ $games->links() }}</div>
@endsection
