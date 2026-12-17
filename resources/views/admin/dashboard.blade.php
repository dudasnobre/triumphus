@extends('layouts.triumphus')
@section('title', 'Painel do administrador')
@section('content')
@php($features = [
  ['Cards de jogadores', 'Cadastre nome, posição, número e foto. Cada jogador vira um card público com gols, assistências e votos.', route('admin.cards.index'), 'Abrir cards'],
  ['Times próprios', 'Registre seus times com escudo, cor, técnico e gênero. Eles aparecem no site na hora.', route('admin.teams.create'), 'Cadastrar time'],
  ['Campeonatos e tabelas', 'Crie campeonatos de futsal ou vôlei, masculino ou feminino. A classificação é calculada sozinha.', route('admin.championships.create'), 'Novo campeonato'],
  ['Mesa ao vivo', 'Controle placar, período e eventos em tempo real. O público acompanha sem recarregar a página.', route('admin.games.index'), 'Ver partidas'],
  ['Prêmios automáticos', 'Artilheiro, rei das assistências e craque da torcida saem dos dados reais das partidas.', route('awards.index'), 'Ver prêmios'],
  ['Usuários e perfis', 'Torcedores consultam e votam. Só administradores cadastram e editam. Promova quem precisar.', route('admin.users.index'), 'Gerenciar acessos'],
])
<section class="relative overflow-hidden rounded-[2rem] border border-[#890620] bg-gradient-to-br from-[#890620]/60 via-[#2c0703] to-black p-7 md:p-10">
  <div class="relative flex flex-wrap items-end justify-between gap-6">
    <div><p class="text-xs font-black uppercase tracking-[0.28em] text-[#f2536d]">Painel do administrador</p>
      <h1 class="mt-2 text-4xl font-black uppercase italic leading-none md:text-6xl">Olá, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
      <div class="mt-3 flex flex-wrap items-center gap-3"><x-role-badge /><span class="text-sm text-[#a29587]">Acesso total: cadastra, edita e gerencia tudo.</span></div></div>
    <div class="flex flex-wrap gap-2"><a href="{{ route('admin.teams.create') }}" class="lime-button">+ Time</a><a href="{{ route('admin.cards.index') }}" class="dark-button">+ Jogador</a><a href="{{ route('admin.championships.create') }}" class="dark-button">+ Campeonato</a><a href="{{ route('admin.games.index') }}" class="dark-button">+ Jogo</a></div>
  </div>
</section>

<div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-6">
  @foreach([['Times', $counts['teams'], 'admin.teams.index'], ['Jogadores', $counts['players'], 'admin.cards.index'], ['Campeonatos', $counts['championships'], 'admin.championships.index'], ['Jogos', $counts['games'], 'admin.games.index'], ['Ao vivo', $counts['live'], 'admin.games.index'], ['Torcedores', $counts['fans'], 'admin.users.index']] as [$l, $n, $r])
    <a href="{{ route($r) }}" class="surface-card p-4 transition hover:border-[#f2536d]"><p class="text-[11px] font-bold uppercase tracking-widest text-[#a29587]">{{ $l }}</p><p class="mt-1 text-5xl font-black italic leading-none text-white">{{ $n }}</p></a>
  @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
  <section class="surface-card p-6 lg:col-span-2">
    <div class="flex items-center justify-between"><h2 class="text-2xl font-black uppercase italic">Primeiros passos</h2><span class="text-sm font-black text-[#f2536d]">{{ $progress }}%</span></div>
    <div class="mt-3 h-2 overflow-hidden rounded-full bg-black"><div class="h-full rounded-full bg-[#890620]" style="width: {{ $progress }}%"></div></div>
    <ul class="mt-5 grid gap-2 sm:grid-cols-2">
    @foreach($steps as [$label, $done, $url])
      <li><a href="{{ $url }}" class="flex items-center gap-3 rounded-xl border border-[#4a2620] p-3 transition hover:border-[#a29587]"><span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-black {{ $done ? 'bg-[#890620] text-white' : 'border border-[#a29587] text-transparent' }}">✓</span><span class="{{ $done ? 'text-[#a29587] line-through' : 'font-bold' }}">{{ $label }}</span></a></li>
    @endforeach
    </ul>
  </section>
  <section class="surface-card p-6">
    <h2 class="text-2xl font-black uppercase italic">Por modalidade</h2>
    <div class="mt-4 space-y-3">@foreach($modalities as $m)<div class="flex items-center justify-between rounded-xl border border-[#4a2620] p-3"><span class="text-sm font-bold">{{ $m['label'] }}</span><span class="text-xs text-[#a29587]">{{ $m['teams'] }} times · {{ $m['games'] }} jogos</span></div>@endforeach</div>
  </section>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
  <section class="surface-card p-6"><h2 class="text-2xl font-black uppercase italic">Ao vivo</h2>
    @forelse($liveGames as $g)<a href="{{ route('admin.games.live', $g) }}" class="mt-3 flex items-center justify-between rounded-xl border border-[#890620] bg-[#890620]/15 p-3"><span class="text-sm font-bold">{{ $g->home?->name }} × {{ $g->away?->name }}</span><span class="text-lg font-black italic">{{ $g->home_score ?? 0 }}–{{ $g->away_score ?? 0 }}</span></a>
    @empty<p class="mt-3 rounded-xl border border-dashed border-[#4a2620] p-5 text-center text-sm text-[#a29587]">Nenhuma partida ao vivo.<br>Abra uma partida e use a mesa ao vivo.</p>@endforelse</section>
  <section class="surface-card p-6"><h2 class="text-2xl font-black uppercase italic">Próximos jogos</h2>
    @forelse($nextGames as $g)<a href="{{ route('admin.games.edit', $g) }}" class="mt-3 flex items-center justify-between rounded-xl border border-[#4a2620] p-3 hover:border-[#a29587]"><span class="text-sm font-bold">{{ $g->home?->name }} × {{ $g->away?->name }}</span><span class="text-xs text-[#a29587]">{{ $g->scheduled_at?->format('d/m H:i') }}</span></a>
    @empty<p class="mt-3 rounded-xl border border-dashed border-[#4a2620] p-5 text-center text-sm text-[#a29587]">Sem jogos agendados.<br><a class="font-bold text-[#f2536d]" href="{{ route('admin.games.index') }}">Agendar partida →</a></p>@endforelse</section>
  <section class="surface-card p-6"><h2 class="text-2xl font-black uppercase italic">Artilheiros</h2>
    @forelse($topScorers as $i => $p)<div class="mt-3 flex items-center gap-3 rounded-xl border border-[#4a2620] p-3"><span class="w-6 text-xl font-black italic text-[#f2536d]">{{ $i + 1 }}º</span><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $p->name }}</p><p class="truncate text-xs text-[#a29587]">{{ $p->team?->name }}</p></div><b class="text-2xl italic">{{ $p->goals }}</b></div>
    @empty<p class="mt-3 rounded-xl border border-dashed border-[#4a2620] p-5 text-center text-sm text-[#a29587]">Os artilheiros aparecem quando houver gols registrados.</p>@endforelse</section>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
  <section class="surface-card p-6"><h2 class="text-2xl font-black uppercase italic">Atividade recente</h2>
    @forelse($recentEvents as $e)<p class="mt-3 border-b border-[#4a2620] pb-3 text-sm last:border-0"><b class="text-[#f2536d]">{{ $e->minute }}'</b> {{ ['goal' => 'Gol', 'assist' => 'Assistência', 'yellow' => 'Cartão amarelo', 'red' => 'Cartão vermelho', 'substitution' => 'Substituição'][$e->type] ?? $e->type }} · {{ $e->player?->name ?? '—' }} <span class="text-[#a29587]">({{ $e->team?->name }})</span></p>
    @empty<p class="mt-3 rounded-xl border border-dashed border-[#4a2620] p-5 text-center text-sm text-[#a29587]">Nenhum evento de partida registrado ainda.</p>@endforelse</section>
  <section class="surface-card p-6"><div class="flex items-center justify-between"><h2 class="text-2xl font-black uppercase italic">Comunidade</h2><a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-[#f2536d]">Gerenciar →</a></div>
    <div class="mt-3 grid grid-cols-3 gap-3 text-center">@foreach([['Usuários', $counts['users']], ['Votos', $counts['votes']], ['Times seguidos', $counts['follows']]] as [$l, $n])<div class="rounded-xl border border-[#4a2620] p-3"><p class="text-3xl font-black italic">{{ $n }}</p><p class="text-[10px] uppercase tracking-wider text-[#a29587]">{{ $l }}</p></div>@endforeach</div>
    @foreach($newUsers as $u)<div class="mt-3 flex items-center justify-between text-sm"><span class="truncate">{{ $u->name }} <span class="text-[#a29587]">· {{ $u->email }}</span></span><x-role-badge :user="$u" /></div>@endforeach</section>
</div>

<h2 class="mb-4 mt-12 text-3xl font-black uppercase italic">O que o Triumphus oferece</h2>
<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
@foreach($features as [$t, $d, $url, $cta])
  <a href="{{ $url }}" class="surface-card group p-6 transition hover:-translate-y-1 hover:border-[#f2536d]"><h3 class="text-xl font-black uppercase italic">{{ $t }}</h3><p class="mt-2 text-sm text-[#a29587]">{{ $d }}</p><span class="mt-4 inline-block text-sm font-black text-[#f2536d] transition group-hover:translate-x-1">{{ $cta }} →</span></a>
@endforeach
</div>
@endsection
