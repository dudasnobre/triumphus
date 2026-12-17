@extends('layouts.triumphus')
@section('title', 'Times e Elencos')
@section('content')
<div class="mb-7"><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Clubes participantes</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-6xl">Times &amp; Elencos</h1></div>
@include('partials.modality-tabs')
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
@forelse($teams as $team)
  <article class="surface-card p-5">
    <div class="flex items-center gap-4"><div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#5c3a33] text-xl font-black" style="{{ $team->color ? 'border-color:'.$team->color.';color:'.$team->color : 'color:#f2536d' }}">{{ $team->acronym ?: mb_substr($team->name, 0, 2) }}</div><div><h2 class="font-black uppercase italic">{{ $team->name }}</h2><p class="mt-1 text-xs text-[#a29587]">{{ $team->championship?->name }}</p></div></div>
    <div class="mt-5 flex items-center justify-between border-t border-[#4a2620] pt-4"><span class="text-xs text-[#a29587]">{{ $team->players->count() }} atletas</span><span class="rounded-full border border-[#5c3a33] px-3 py-1 text-[10px] font-black uppercase text-[#a29587]">{{ $team->status === 'active' ? 'Ativo' : 'Inativo' }}</span></div>
  </article>
@empty
  <div class="surface-card col-span-full px-6 py-14 text-center"><p class="text-lg font-bold">Nenhum time cadastrado</p></div>
@endforelse
</div>
@endsection
