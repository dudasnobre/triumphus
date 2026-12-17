@extends('layouts.triumphus')
@section('title', 'Prêmios e destaques')
@section('content')
<div class="mb-6"><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Quem se destacou</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-6xl">Prêmios</h1>
  <p class="mt-2 max-w-2xl text-[#a29587]">Os destaques saem automaticamente dos gols, assistências e votos registrados nas partidas. Nada é inventado.</p></div>
@include('partials.modality-tabs')
<div class="grid gap-6 lg:grid-cols-3">
@foreach($awards as [$title, $desc, $unit, $rows])
  <section class="surface-card p-5">
    <h2 class="text-2xl font-black uppercase italic text-white">🏆 {{ $title }}</h2><p class="mb-4 text-sm text-[#a29587]">{{ $desc }}</p>
    @forelse($rows as $i => $r)
      <a href="{{ route('players.index', ['q' => $r['player']->name]) }}" class="mb-2 flex items-center gap-3 rounded-xl border p-3 transition hover:bg-[#3d0b07] {{ $i === 0 ? 'border-[#890620] bg-[#890620]/20' : 'border-[#4a2620]' }}">
        <span class="w-7 text-center text-2xl font-black italic {{ $i === 0 ? 'text-[#f2536d]' : 'text-[#a29587]' }}">{{ $i + 1 }}º</span>
        <div class="min-w-0 flex-1"><p class="truncate font-black">{{ $r['player']->name }}</p><p class="truncate text-xs text-[#a29587]">{{ $r['player']->team?->name }}</p></div>
        <div class="text-right"><p class="text-3xl font-black italic leading-none text-white">{{ $r['total'] }}</p><p class="text-[10px] uppercase tracking-wider text-[#a29587]">{{ $unit }}</p></div>
      </a>
    @empty
      <div class="rounded-xl border border-dashed border-[#4a2620] p-6 text-center text-sm text-[#a29587]">Ainda sem dados para este prêmio nesta modalidade.</div>
    @endforelse
  </section>
@endforeach
</div>
@endsection
