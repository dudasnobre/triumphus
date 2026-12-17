@extends('layouts.triumphus')
@section('title', 'Gerenciar atletas')
@section('content')
<div class="mb-7 flex items-end justify-between"><div><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Elencos</p><h1 class="mt-2 text-4xl font-black uppercase italic">Atletas</h1></div><a href="{{ route('admin.players.create') }}" class="lime-button">Cadastrar atleta</a></div>
<div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
  @foreach([['Total de atletas', $counts['total']], ['Ativos', $counts['active']], ['Lesionados', $counts['injured']], ['Suspensos', $counts['suspended']]] as [$l, $n])
    <div class="surface-card p-4"><p class="text-xs uppercase tracking-wider text-[#a29587]">{{ $l }}</p><p class="text-4xl font-black italic text-[#f2536d]">{{ $n }}</p></div>
  @endforeach
</div>
<form method="GET" class="mb-5 grid gap-3 md:grid-cols-[2fr_1.5fr_1.2fr_1.2fr_auto]">
  <input name="q" value="{{ request('q') }}" placeholder="Buscar nome ou apelido" class="rounded-xl border-[#5c3a33] bg-black text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]">
  <select name="team_id" class="rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Todos os times</option>@foreach($teams as $t)<option value="{{ $t->id }}" @selected((string) request('team_id') === (string) $t->id)>{{ $t->name }}</option>@endforeach</select>
  <select name="role" class="rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Todas as funções</option>@foreach($roles as $r)<option @selected(request('role') === $r)>{{ $r }}</option>@endforeach</select>
  <select name="status" class="rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Qualquer situação</option>@foreach(['active' => 'Ativo', 'injured' => 'Lesionado', 'suspended' => 'Suspenso'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select>
  <button class="lime-button">Filtrar</button>
</form>
<div class="surface-card overflow-hidden">
@forelse($players as $player)
  <div class="flex flex-col gap-4 border-b border-[#4a2620] p-5 last:border-0 sm:flex-row sm:items-center sm:justify-between"><div class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-full border border-[#5c3a33] text-lg font-black text-[#f2536d]">{{ $player->number ?? '—' }}</span><div><p class="font-black">{{ $player->name }} @if($player->nickname)<span class="text-[#a29587]">“{{ $player->nickname }}”</span>@endif</p><p class="mt-1 text-xs text-[#a29587]">{{ $player->team?->name }} · {{ $player->role ?: $player->position ?: 'Sem função' }} · {{ ['active'=>'Ativo','injured'=>'Lesionado','suspended'=>'Suspenso'][$player->status] ?? $player->status }}</p></div></div><div class="flex gap-4 text-sm"><a class="text-[#f2536d]" href="{{ route('admin.players.edit', $player) }}">Editar / Transferir</a><form method="POST" action="{{ route('admin.players.destroy', $player) }}" onsubmit="return confirm('Excluir atleta?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form></div></div>
@empty<p class="px-5 py-14 text-center text-[#a29587]">Nenhum atleta encontrado. Ajuste os filtros ou cadastre um novo atleta.</p>
@endforelse
</div>
@if(method_exists($players,'links'))<div class="mt-5">{{ $players->links() }}</div>@endif
@endsection
