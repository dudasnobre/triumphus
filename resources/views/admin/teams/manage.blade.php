@extends('layouts.triumphus')
@section('title', 'Gerenciar times')
@section('content')
<div class="mb-7 flex items-end justify-between"><div><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Gestão esportiva</p><h1 class="mt-2 text-4xl font-black uppercase italic">Times</h1></div><a href="{{ route('admin.teams.create') }}" class="lime-button">Cadastrar time</a></div>
<div class="surface-card overflow-hidden">
@forelse($teams as $team)
  <div class="flex flex-col gap-4 border-b border-[#4a2620] p-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-4"><div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#5c3a33] font-black" style="{{ $team->color ? 'color:'.$team->color.';border-color:'.$team->color : 'color:#f2536d' }}">{{ $team->acronym ?: mb_substr($team->name,0,2) }}</div><div><p class="font-black uppercase">{{ $team->name }}</p><p class="mt-1 text-xs text-[#a29587]">{{ $team->championship?->name }} · {{ $team->players->count() }} atletas · {{ $team->status === 'active' ? 'Ativo' : 'Inativo' }}</p></div></div>
    <div class="flex gap-4 text-sm"><a class="text-[#f2536d]" href="{{ route('admin.cards.index', ['team_id' => $team->id]) }}">Cards</a><a class="text-[#f2536d]" href="{{ route('admin.teams.players.index', $team) }}">Elenco</a><a class="text-[#f1ebe4]" href="{{ route('admin.teams.edit', $team) }}">Editar</a><form method="POST" action="{{ route('admin.teams.destroy', $team) }}" onsubmit="return confirm('Excluir time e elenco?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form></div>
  </div>
@empty<p class="px-5 py-14 text-center text-[#a29587]">Nenhum time cadastrado.</p>
@endforelse
</div>
@endsection
