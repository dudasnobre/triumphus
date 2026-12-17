@extends('layouts.triumphus')
@section('title', 'Meu painel')
@section('content')
@php($guide = [
  ['Siga seus times', 'Abra a página de um time e toque em “Seguir”. Os jogos e resultados dele aparecem aqui.', route('teams.index'), 'Ver times'],
  ['Acompanhe ao vivo', 'Placar e lance a lance atualizam sozinhos, sem precisar recarregar.', route('live.index'), 'Ir para o ao vivo'],
  ['Vote no craque', 'Em jogos ao vivo ou encerrados, escolha o melhor jogador da partida (1 voto por jogo).', route('games.index'), 'Ver jogos'],
  ['Veja os cards', 'Todos os jogadores com número, posição, gols, assistências e votos.', route('players.index'), 'Ver jogadores'],
  ['Prêmios', 'Artilheiro, assistências e craque da torcida, calculados dos dados reais.', route('awards.index'), 'Ver prêmios'],
  ['Busque tudo', 'Encontre time, jogador ou campeonato pelo nome.', route('search'), 'Buscar'],
])
<section class="relative overflow-hidden rounded-[2rem] border border-[#890620] bg-gradient-to-br from-[#890620]/50 via-[#2c0703] to-black p-7 md:p-10">
  <p class="text-xs font-black uppercase tracking-[0.28em] text-[#f2536d]">Meu painel</p>
  <h1 class="mt-2 text-4xl font-black uppercase italic leading-none md:text-6xl">Olá, {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->first() }}</h1>
  <div class="mt-3"><x-role-badge /></div>
  <p class="mt-3 max-w-2xl text-[#a29587]">Sua conta é de <b class="text-white">consulta</b>: você acompanha, segue times e vota no craque. Cadastrar times, jogadores e jogos é função do administrador.</p>
  <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('live.index') }}" class="lime-button">Ao vivo</a><a href="{{ route('games.index') }}" class="dark-button">Jogos</a><a href="{{ route('search') }}" class="dark-button">Buscar</a><a href="{{ route('profile.edit') }}" class="dark-button">Perfil</a></div>
</section>

<div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
  @foreach([['Times que sigo', $teams->count()], ['Jogos ao vivo', $live->count()], ['Próximos jogos', $upcoming->count()], ['Meus votos', $votes]] as [$l, $n])
    <div class="surface-card p-4"><p class="text-[11px] font-bold uppercase tracking-widest text-[#a29587]">{{ $l }}</p><p class="mt-1 text-5xl font-black italic leading-none">{{ $n }}</p></div>
  @endforeach
</div>

<h2 class="mb-4 mt-10 text-3xl font-black uppercase italic">Meus times</h2>
@if($teams->isEmpty())
  <div class="rounded-3xl border border-dashed border-[#4a2620] p-8 text-center"><p class="font-bold">Você ainda não segue nenhum time</p><p class="mt-1 text-sm text-[#a29587]">Siga seus times para ver os jogos deles aqui.</p>
    @if($suggested->isNotEmpty())<div class="mt-5 flex flex-wrap justify-center gap-3">@foreach($suggested as $t)<a href="{{ route('teams.show', $t) }}" class="rounded-full border border-[#4a2620] px-4 py-2 text-sm font-bold hover:border-[#f2536d]">{{ $t->name }} <span class="text-[#a29587]">({{ $t->players_count }})</span></a>@endforeach</div>@else<a href="{{ route('teams.index') }}" class="lime-button mt-5">Ver times</a>@endif</div>
@else
  <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">@foreach($teams as $t)<a href="{{ route('teams.show', $t) }}" class="surface-card flex items-center gap-4 p-4 hover:border-[#f2536d]"><span class="flex h-12 w-12 items-center justify-center rounded-xl border-2 bg-black text-sm font-black" style="border-color: {{ $t->color ?: '#890620' }}">{{ $t->acronym ?: mb_substr($t->name, 0, 3) }}</span><div><p class="font-black">{{ $t->name }}</p><p class="text-xs text-[#a29587]">{{ \App\Support\Modality::label($t->sport, $t->gender) }} · {{ $t->players_count }} jogadores</p></div></a>@endforeach</div>
  <div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div><h3 class="mb-3 text-xl font-black uppercase italic">Próximos dos meus times</h3><div class="surface-card divide-y divide-[#4a2620]">@forelse($myNext as $g)<a href="{{ route('games.show', $g) }}" class="flex justify-between p-4 hover:bg-[#3d0b07]"><b>{{ $g->home?->name }} × {{ $g->away?->name }}</b><span class="text-sm text-[#a29587]">{{ $g->scheduled_at?->format('d/m H:i') }}</span></a>@empty<p class="p-6 text-center text-sm text-[#a29587]">Sem jogos agendados dos seus times.</p>@endforelse</div></div>
    <div><h3 class="mb-3 text-xl font-black uppercase italic">Últimos resultados</h3><div class="surface-card divide-y divide-[#4a2620]">@forelse($myResults as $g)<a href="{{ route('games.show', $g) }}" class="flex justify-between p-4 hover:bg-[#3d0b07]"><b>{{ $g->home?->name }} × {{ $g->away?->name }}</b><b class="text-lg italic">{{ $g->home_score }}–{{ $g->away_score }}</b></a>@empty<p class="p-6 text-center text-sm text-[#a29587]">Nenhum resultado dos seus times ainda.</p>@endforelse</div></div>
  </div>
@endif

<div class="mt-10 grid gap-6 lg:grid-cols-2">
  <section><h2 class="mb-3 text-2xl font-black uppercase italic">Ao vivo agora</h2>
    @forelse($live as $g)<a href="{{ route('games.show', $g) }}" class="surface-card mb-3 flex items-center justify-between border-[#890620] p-4"><b>{{ $g->home?->name }} × {{ $g->away?->name }}</b><span class="text-2xl font-black italic text-[#f2536d]">{{ $g->home_score ?? 0 }}–{{ $g->away_score ?? 0 }}</span></a>
    @empty<div class="rounded-2xl border border-dashed border-[#4a2620] p-8 text-center text-[#a29587]">Nenhuma partida acontecendo agora.</div>@endforelse</section>
  <section><h2 class="mb-3 text-2xl font-black uppercase italic">Artilheiros</h2>
    @forelse($topScorers as $i => $p)<div class="surface-card mb-3 flex items-center gap-3 p-4"><span class="w-7 text-2xl font-black italic text-[#f2536d]">{{ $i + 1 }}º</span><div class="min-w-0 flex-1"><b class="block truncate">{{ $p->name }}</b><span class="text-xs text-[#a29587]">{{ $p->team?->name }}</span></div><b class="text-3xl italic">{{ $p->goals }}</b></div>
    @empty<div class="rounded-2xl border border-dashed border-[#4a2620] p-8 text-center text-[#a29587]">Sem gols registrados ainda.</div>@endforelse</section>
</div>

<h2 class="mb-4 mt-12 text-3xl font-black uppercase italic">O que você pode fazer aqui</h2>
<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">@foreach($guide as [$t, $d, $url, $cta])<a href="{{ $url }}" class="surface-card group p-6 transition hover:-translate-y-1 hover:border-[#f2536d]"><h3 class="text-xl font-black uppercase italic">{{ $t }}</h3><p class="mt-2 text-sm text-[#a29587]">{{ $d }}</p><span class="mt-4 inline-block text-sm font-black text-[#f2536d] transition group-hover:translate-x-1">{{ $cta }} →</span></a>@endforeach</div>
@endsection
