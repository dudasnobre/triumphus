@extends('layouts.triumphus')
@section('title', 'Ao Vivo')
@section('content')
<div class="mb-7 flex items-end justify-between">
  <div><p class="text-xs font-black uppercase tracking-[0.24em] text-red-400">Transmissão ao vivo</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-6xl">Jogos em andamento</h1></div>
  <span class="hidden items-center gap-2 rounded-full border border-red-500/30 bg-[#f2536d]/10 px-4 py-2 text-xs font-black text-red-300 sm:flex"><span class="h-2 w-2 animate-pulse rounded-full bg-[#f2536d]"></span> AO VIVO</span>
</div>

<div id="live-games" class="grid gap-5 lg:grid-cols-2">
  @forelse($games as $game)
    <article class="surface-card overflow-hidden" data-game-id="{{ $game->id }}">
      <div class="flex items-center justify-between border-b border-[#4a2620] px-5 py-3"><span class="text-xs font-bold text-[#a29587]">{{ $game->championship->name }}</span><span class="flex items-center gap-2 text-[10px] font-black text-red-400"><span class="h-2 w-2 animate-pulse rounded-full bg-[#f2536d]"></span> AO VIVO</span></div>
      <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-4 px-5 py-7 text-center">
        <div><p class="font-black uppercase">{{ $game->home->name }}</p></div>
        <div class="min-w-28 rounded-2xl border border-[#5c3a33] bg-[#000000] px-4 py-3"><div class="flex items-center justify-center gap-3 text-4xl font-black text-[#f2536d]"><span data-home-score>{{ $game->home_score ?? 0 }}</span><span class="text-sm text-[#8a7e72]">×</span><span data-away-score>{{ $game->away_score ?? 0 }}</span></div><p class="mt-2 text-[10px] font-bold uppercase text-[#a29587]"><span data-period>{{ $game->period ?: '1º Tempo' }}</span> · <span data-minute>{{ $game->minute ?? 0 }}'</span></p></div>
        <div><p class="font-black uppercase">{{ $game->away->name }}</p></div>
      </div>
      <div class="border-t border-[#4a2620] px-5 py-4"><p class="mb-3 text-[10px] font-black uppercase tracking-widest text-[#a29587]">Últimos lances</p><div data-events class="space-y-2">@forelse($game->events->sortByDesc('minute')->take(6) as $event)<p class="text-sm text-[#a29587]"><b class="text-[#f2536d]">{{ $event->minute }}'</b> {{ $event->player?->name ?: $event->team?->name }} · {{ ['goal'=>'Gol','assist'=>'Assistência','yellow'=>'Cartão amarelo','red'=>'Cartão vermelho','substitution'=>'Substituição'][$event->type] ?? $event->type }}</p>@empty<p class="text-sm text-[#8a7e72]">Aguardando o primeiro lance.</p>@endforelse</div></div>
    </article>
  @empty
    <div class="surface-card col-span-full px-6 py-16 text-center"><p class="text-2xl font-black uppercase italic">Nenhuma partida ao vivo</p><p class="mt-2 text-sm text-[#a29587]">Quando uma partida começar, ela aparecerá aqui automaticamente.</p></div>
  @endforelse
</div>

<script>
async function refreshLiveGames() {
  try {
    const response = await fetch(@json(route('live.json')), { headers: { 'Accept': 'application/json' } });
    if (!response.ok) return;
    const data = await response.json();
    const container = document.querySelector('#live-games');
    if (!data.games.length) {
      container.innerHTML = '<div class="surface-card col-span-full px-6 py-16 text-center"><p class="text-2xl font-black uppercase italic">Nenhuma partida ao vivo</p><p class="mt-2 text-sm text-[#a29587]">Acompanhe novamente em instantes.</p></div>';
      return;
    }
    data.games.forEach(game => {
      const card = container.querySelector(`[data-game-id="${game.id}"]`);
      if (!card) return;
      card.querySelector('[data-home-score]').textContent = game.home_score ?? 0;
      card.querySelector('[data-away-score]').textContent = game.away_score ?? 0;
      card.querySelector('[data-period]').textContent = game.period ?? '1º Tempo';
      card.querySelector('[data-minute]').textContent = `${game.minute ?? 0}'`;
      card.querySelector('[data-events]').innerHTML = game.events.length ? game.events.map(event => `<p class="text-sm text-[#a29587]"><b class="text-[#f2536d]">${event.minute}'</b> ${event.player || event.team || 'Jogo'} · ${event.detail || event.type}</p>`).join('') : '<p class="text-sm text-[#8a7e72]">Aguardando o primeiro lance.</p>';
    });
  } catch (error) {}
}
setInterval(refreshLiveGames, 12000);
</script>
@endsection
