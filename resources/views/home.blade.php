@extends('layouts.triumphus')
@section('title', 'Início')
@section('content')
{{-- HERO editorial --}}
<section class="relative -mx-5 -mt-24 overflow-hidden px-5 pb-16 pt-32 lg:-mx-8 lg:px-8">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_70%_20%,#890620_0%,#2c0703_38%,#000_72%)] opacity-80"></div>
  <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.12]" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true">
    <rect x="80" y="60" width="1040" height="480" rx="6"/><line x1="600" y1="60" x2="600" y2="540"/><circle cx="600" cy="300" r="90"/><circle cx="600" cy="300" r="4" fill="#fff"/>
    <path d="M80 190h110v220H80M1120 190H1010v220h110"/><path d="M80 240h45v120H80M1120 240h-45v120h45"/>
  </svg>
  <div class="relative mx-auto max-w-7xl">
    <div class="flex flex-col gap-2 text-[clamp(3.2rem,11.5vw,10rem)] font-extrabold leading-[0.9] tracking-[-0.045em] md:flex-row md:items-baseline md:justify-between">
      <span class="text-white">Movimento.</span><span class="text-[#f2536d]">Disciplina.</span><span class="text-white">Resultado.</span>
    </div>
    <div class="mt-10 grid items-end gap-8 md:grid-cols-[1fr_auto_1fr]">
      <p class="max-w-xs text-sm text-[#a29587]">Campeonatos de futsal e vôlei, masculino e feminino, com times, elencos e placares reais de quem organiza.</p>
      <div class="rounded-3xl border border-[#a29587]/30 bg-black/50 p-5 backdrop-blur-md">
        <p class="text-xs font-bold uppercase tracking-widest text-[#a29587]">Hoje no Triumphus</p>
        <div class="mt-3 grid grid-cols-4 gap-5">@foreach($stats as $label => $n)<div><p class="text-4xl font-black italic leading-none text-white">{{ $n }}</p><p class="mt-1 text-[10px] uppercase tracking-wider text-[#a29587]">{{ $label }}</p></div>@endforeach</div>
      </div>
      <div class="flex flex-col items-start gap-4 md:items-end">
        <a href="{{ route('live.index') }}" class="link-arrow">Ver ao vivo <span aria-hidden="true">↗</span></a>
        <a href="{{ route('players.index') }}" class="text-sm font-bold text-[#a29587] hover:text-white">Ver cards dos jogadores →</a>
      </div>
    </div>
  </div>
</section>

{{-- Faixa rolando --}}
<div class="marquee -mx-5 overflow-hidden border-y border-[#4a2620] bg-black py-3 lg:-mx-8" aria-hidden="true">
  <div class="marquee-track text-xs font-black uppercase tracking-[0.5em] text-[#a29587]/70">
    @for($i = 0; $i < 24; $i++)<span class="px-6">Triumphus <span class="text-[#f2536d]">•</span> Futsal <span class="text-[#f2536d]">•</span> Vôlei</span>@endfor
  </div>
</div>

{{-- Ao vivo --}}
@if($liveGames->isNotEmpty())
<section class="mt-14">
  <div class="mb-5 flex items-center justify-between"><h2 class="flex items-center gap-3 text-3xl font-black uppercase italic"><span class="flex items-center gap-1.5 rounded-full bg-[#f2536d] px-3 py-1 text-xs not-italic text-white"><span class="h-2 w-2 animate-pulse rounded-full bg-white"></span>AO VIVO</span>Acontecendo agora</h2><a href="{{ route('live.index') }}" class="link-arrow">Acompanhar <span aria-hidden="true">↗</span></a></div>
  <div class="grid gap-4 lg:grid-cols-{{ min($liveGames->count(), 3) }}">
  @foreach($liveGames as $g)
    <a href="{{ route('games.show', $g) }}" class="group rounded-3xl border border-[#890620] bg-gradient-to-br from-[#890620]/40 to-black p-6 transition hover:-translate-y-1">
      <p class="text-xs font-bold uppercase tracking-widest text-[#a29587]">{{ $g->championship?->name }} · {{ $g->period ?? 'Em andamento' }} {{ $g->minute ? $g->minute."'" : '' }}</p>
      <div class="mt-4 grid grid-cols-[1fr_auto_1fr] items-center gap-3 text-center"><p class="text-lg font-black uppercase">{{ $g->home?->name }}</p><p class="text-6xl font-black italic text-white">{{ $g->home_score ?? 0 }}<span class="mx-1 text-[#f2536d]">×</span>{{ $g->away_score ?? 0 }}</p><p class="text-lg font-black uppercase">{{ $g->away?->name }}</p></div>
    </a>
  @endforeach
  </div>
</section>
@endif

{{-- Modalidades --}}
<section class="mt-20">
  <div class="mx-auto mb-8 max-w-3xl text-center"><h2 class="text-4xl font-black uppercase italic leading-[0.95] md:text-6xl">Sinta a energia<br>do esporte</h2><p class="mt-4 text-[#a29587]">Escolha a modalidade e veja jogos, times e destaques só dela.</p></div>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @foreach($modalities as $m)
    <a href="{{ route('games.index', ['modalidade' => $m['key']]) }}" class="group relative overflow-hidden rounded-3xl border border-[#4a2620] bg-[#2c0703] p-6 transition hover:border-[#f2536d]">
      <span class="pointer-events-none absolute -bottom-6 -right-3 text-[8rem] font-black italic leading-none text-white/[0.05]">{{ $m['sport'] === 'futsal' ? 'F' : 'V' }}</span>
      <p class="text-xs font-bold uppercase tracking-widest text-[#a29587]">{{ $m['sport'] === 'futsal' ? 'Quadra' : 'Rede' }}</p>
      <h3 class="mt-2 text-2xl font-black uppercase italic leading-tight">{{ $m['label'] }}</h3>
      <p class="mt-6 text-sm text-[#a29587]"><b class="text-white">{{ $m['games'] }}</b> jogos · <b class="text-white">{{ $m['teams'] }}</b> times</p>
      <span class="mt-4 inline-block text-[#f2536d] transition group-hover:translate-x-1">Ver jogos →</span>
    </a>
  @endforeach
  </div>
</section>

{{-- Craques (carrossel) --}}
<section class="mt-20">
  <div class="mb-5 flex items-center gap-4"><h2 class="whitespace-nowrap text-2xl font-black uppercase italic md:text-3xl">Craques em campo</h2><span class="hidden h-px flex-1 bg-[#4a2620] md:block"></span><a href="{{ route('players.index') }}" class="link-arrow whitespace-nowrap">Ver todos <span aria-hidden="true">→</span></a></div>
  @if($featured->isEmpty())
    <div class="rounded-3xl border border-dashed border-[#4a2620] p-12 text-center text-[#a29587]">Ainda não há jogadores cadastrados. Quando o administrador cadastrar os elencos, os cards aparecem aqui.</div>
  @else
    <div class="snap-row -mx-5 flex gap-4 overflow-x-auto px-5 pb-4 lg:-mx-8 lg:px-8">@foreach($featured as $p)<div class="w-72 shrink-0"><x-player-card :player="$p" /></div>@endforeach</div>
    <p class="mt-1 text-xs text-[#a29587]">Deslize para ver mais →</p>
  @endif
</section>

{{-- Próximos jogos e resultados --}}
<section class="mt-20 grid gap-6 lg:grid-cols-2">
  <div><div class="mb-4 flex items-end justify-between"><h2 class="text-3xl font-black uppercase italic">Próximos jogos</h2><a href="{{ route('games.index') }}" class="link-arrow">Agenda <span aria-hidden="true">↗</span></a></div>
    <div class="surface-card divide-y divide-[#4a2620]">
    @forelse($upcoming as $g)
      <a href="{{ route('games.show', $g) }}" class="flex items-center justify-between gap-3 p-4 hover:bg-[#3d0b07]"><span class="font-bold">{{ $g->home?->name }} <span class="text-[#f2536d]">×</span> {{ $g->away?->name }}</span><span class="text-right text-sm text-[#a29587]">{{ $g->scheduled_at?->format('d/m · H:i') }}<br><span class="text-[10px] uppercase">{{ \App\Support\Modality::label($g->championship?->sport, $g->championship?->gender) }}</span></span></a>
    @empty<p class="p-8 text-center text-[#a29587]">Nenhuma partida agendada.</p>@endforelse</div></div>
  <div><div class="mb-4 flex items-end justify-between"><h2 class="text-3xl font-black uppercase italic">Últimos resultados</h2><a href="{{ route('games.index') }}" class="link-arrow">Todos <span aria-hidden="true">↗</span></a></div>
    <div class="surface-card divide-y divide-[#4a2620]">
    @forelse($results as $g)
      <a href="{{ route('games.show', $g) }}" class="flex items-center justify-between gap-3 p-4 hover:bg-[#3d0b07]"><span class="font-bold">{{ $g->home?->name }}</span><span class="text-2xl font-black italic text-white">{{ $g->home_score }} <span class="text-[#f2536d]">×</span> {{ $g->away_score }}</span><span class="text-right font-bold">{{ $g->away?->name }}</span></a>
    @empty<p class="p-8 text-center text-[#a29587]">Nenhum resultado registrado.</p>@endforelse</div></div>
</section>

{{-- Campeonatos --}}
<section id="campeonatos" class="mt-20">
  <h2 class="mb-5 text-3xl font-black uppercase italic">Campeonatos</h2>
  <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
  @forelse($championships as $c)
    <a href="{{ route('championships.show', $c) }}" class="surface-card group p-6 transition hover:border-[#f2536d]"><p class="text-xs font-bold uppercase tracking-widest text-[#f2536d]">{{ \App\Support\Modality::label($c->sport, $c->gender) }}</p><h3 class="mt-2 text-2xl font-black uppercase italic leading-tight">{{ $c->name }}</h3><p class="mt-4 text-sm text-[#a29587]">Classificação e jogos →</p></a>
  @empty<p class="rounded-3xl border border-dashed border-[#4a2620] p-10 text-center text-[#a29587] md:col-span-3">Nenhum campeonato publicado ainda.</p>@endforelse</div>
</section>

{{-- CTA --}}
<section class="relative mt-20 overflow-hidden rounded-[2rem] border border-[#890620] bg-gradient-to-br from-[#890620] to-[#2c0703] p-8 md:p-14">
  <h2 class="max-w-3xl text-4xl font-black uppercase italic leading-[0.95] md:text-6xl">Eleve o seu jogo.</h2>
  <p class="mt-4 max-w-xl text-white/80">Crie sua conta para seguir seus times, votar no craque da partida e acompanhar tudo em um painel só seu.</p>
  <div class="mt-7 flex flex-wrap gap-3">@auth<a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="rounded-full bg-white px-6 py-3 text-sm font-black uppercase tracking-wide text-black hover:bg-[#a29587]">Abrir meu painel</a>@else<a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 text-sm font-black uppercase tracking-wide text-black hover:bg-[#a29587]">Criar conta grátis</a>@endauth<a href="{{ route('awards.index') }}" class="rounded-full border border-white/40 px-6 py-3 text-sm font-black uppercase tracking-wide hover:border-white">Ver prêmios</a></div>
</section>
@endsection
