@php($liveCount = \App\Models\Game::where('status', 'live')->whereHas('home')->whereHas('away')->count())
@php($links = [
    ['Início', route('home'), request()->routeIs('home')],
    ['Ao Vivo', route('live.index'), request()->routeIs('live.*')],
    ['Campeonatos', route('home').'#campeonatos', false],
    ['Times & Elencos', route('teams.index'), request()->routeIs('teams.*')],
    ['Jogos', route('games.index'), request()->routeIs('games.*')],
    ['Jogadores', route('players.index'), request()->routeIs('players.*')],
    ['Prêmios', route('awards.index'), request()->routeIs('awards.*')],
])
<header x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 border-b border-[#4a2620] bg-[#000000]/95 backdrop-blur-xl">
  <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-8">
    <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Triumphus, início">
      <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#f2536d]/30 bg-[#f2536d]/10 text-lg font-black italic text-[#f2536d]">T</span>
      <span class="text-xl font-black uppercase italic tracking-[0.12em] text-white group-hover:text-[#f2536d]">{{ config('app.name') }}</span>
    </a>

    <nav class="hidden items-center gap-6 text-sm font-bold lg:flex" aria-label="Principal">
      @foreach($links as [$label, $url, $active])
        <a href="{{ $url }}" class="flex items-center gap-2 transition hover:text-[#f2536d] {{ $active ? 'text-[#f2536d]' : 'text-[#f1ebe4]' }}">{{ $label }}
          @if($label === 'Ao Vivo' && $liveCount)<span class="flex items-center gap-1 rounded-full bg-[#f2536d] px-2 py-0.5 text-[10px] text-white"><span class="h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>{{ $liveCount }}</span>@endif</a>
      @endforeach
    </nav>

    <div class="flex items-center gap-2">
      <a href="{{ route('search') }}" aria-label="Buscar" class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#4a2620] text-[#f1ebe4] hover:border-[#f2536d] hover:text-[#f2536d]"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-4-4"/></svg></a>
      <div class="hidden items-center gap-2 sm:flex">
        @auth
          <x-role-badge class="hidden xl:inline-flex" />
          <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="lime-button px-4 py-2">Meu Painel</a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="rounded-full px-3 py-2 text-sm font-bold text-[#f1ebe4] transition hover:text-[#f2536d]">Sair</button></form>
        @else
          <a href="{{ route('register') }}" class="dark-button px-4 py-2">Criar Conta</a>
          <a href="{{ route('login') }}" class="lime-button px-4 py-2">Entrar</a>
        @endauth
      </div>
      <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu" class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#4a2620] text-[#f1ebe4] lg:hidden">
        <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
  </div>

  <div x-show="open" x-cloak x-transition class="border-t border-[#4a2620] bg-[#000000] lg:hidden">
    <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-5 py-4" aria-label="Menu móvel">
      @foreach($links as [$label, $url, $active])
        <a href="{{ $url }}" class="flex items-center justify-between rounded-xl px-4 py-3 font-bold hover:bg-[#2c0703] {{ $active ? 'text-[#f2536d]' : 'text-[#f1ebe4]' }}">{{ $label }}
          @if($label === 'Ao Vivo' && $liveCount)<span class="rounded-full bg-[#f2536d] px-2 py-0.5 text-[10px] text-white">{{ $liveCount }} ao vivo</span>@endif</a>
      @endforeach
      <div class="mt-3 grid gap-2 border-t border-[#4a2620] pt-4">
        @auth
          <x-role-badge class="justify-self-start" />
          <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="lime-button">Meu Painel</a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dark-button w-full">Sair</button></form>
        @else
          <a href="{{ route('login') }}" class="lime-button">Entrar</a>
          <a href="{{ route('register') }}" class="dark-button">Criar Conta</a>
        @endauth
      </div>
    </nav>
  </div>
</header>
