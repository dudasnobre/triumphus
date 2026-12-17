@props(['player', 'admin' => false, 'compact' => false])
@php($color = $player->team?->color ?: '#890620')
@php($status = ['active' => 'Ativo', 'injured' => 'Lesionado', 'suspended' => 'Suspenso'][$player->status] ?? $player->status)
<article class="group relative overflow-hidden rounded-2xl border border-[#4a2620] bg-[#2c0703] transition hover:-translate-y-1 hover:border-[#a29587]/60" style="--c: {{ $color }}">
  <div class="absolute inset-x-0 top-0 h-1" style="background: {{ $color }}"></div>
  <span class="pointer-events-none absolute -right-2 top-3 select-none text-[120px] font-black italic leading-none text-white/[0.06]">{{ $player->number ?? '' }}</span>
  <div class="relative p-5">
    <div class="flex items-start justify-between gap-3">
      @if($player->photo_path)
        <img src="{{ asset('storage/'.$player->photo_path) }}" alt="Foto de {{ $player->name }}" loading="lazy" class="h-20 w-20 rounded-2xl border-2 object-cover" style="border-color: {{ $color }}">
      @else
        <span class="flex h-20 w-20 items-center justify-center rounded-2xl border-2 bg-black text-2xl font-black text-white" style="border-color: {{ $color }}">{{ \Illuminate\Support\Str::of($player->name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>
      @endif
      <div class="text-right"><p class="text-5xl font-black italic leading-none text-white">{{ $player->number ?? '—' }}</p><p class="mt-1 text-[10px] font-bold uppercase tracking-widest text-[#a29587]">{{ $player->position ?: 'Posição' }}</p></div>
    </div>
    <h3 class="mt-4 text-xl font-black uppercase italic leading-tight text-white">{{ $player->name }}</h3>
    @if($player->nickname)<p class="text-sm font-semibold text-[#f2536d]">“{{ $player->nickname }}”</p>@endif
    <p class="mt-1 text-xs text-[#a29587]">{{ $player->team?->name ?? 'Sem time' }} · {{ $player->role ?: 'Jogador' }}</p>
    <span class="mt-3 inline-block rounded-full border px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest {{ $player->status === 'active' ? 'border-[#a29587]/50 text-[#a29587]' : 'border-[#f2536d]/60 text-[#f2536d]' }}">{{ $status }}</span>
    @unless($compact)
    @isset($player->goals)
      <dl class="mt-4 grid grid-cols-4 gap-2 border-t border-[#4a2620] pt-3 text-center">
        @foreach([['Gols', $player->goals], ['Assist.', $player->assists], ['Cartões', ($player->yellows ?? 0) + ($player->reds ?? 0)], ['Votos', $player->votes_total]] as [$l, $n])
          <div><dd class="text-2xl font-black italic text-white">{{ $n ?? 0 }}</dd><dt class="text-[10px] uppercase tracking-wider text-[#a29587]">{{ $l }}</dt></div>
        @endforeach
      </dl>
    @endisset
    @endunless
    @if($admin)
      <div class="mt-4 flex items-center justify-between border-t border-[#4a2620] pt-3 text-sm">
        <a class="font-bold text-[#f2536d] hover:text-white" href="{{ route('admin.players.edit', $player) }}">Editar / transferir</a>
        <form method="POST" action="{{ route('admin.players.destroy', $player) }}" onsubmit="return confirm('Excluir {{ addslashes($player->name) }}?')">@csrf @method('DELETE')<button class="text-[#a29587] hover:text-[#f2536d]">Excluir</button></form>
      </div>
    @endif
  </div>
</article>
