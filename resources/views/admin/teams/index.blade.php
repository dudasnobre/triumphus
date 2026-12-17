@extends('layouts.triumphus')
@section('title', 'Equipes')
@section('content')
<a href="{{ route('admin.championships.edit', $c) }}" class="text-[#a29587]">← {{ $c->name }}</a>
<h1 class="text-5xl font-black italic uppercase mb-6">Equipes</h1>
@include('partials.errors')
<form method="POST" action="{{ route('admin.championships.teams.store', $c) }}" enctype="multipart/form-data" class="grid md:grid-cols-[2fr_2fr_auto] gap-3 mb-8 items-end">@csrf
  <label>Nome<input name="name" required maxlength="60" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Escudo (jpg, png ou webp, até 2 MB)<input type="file" name="shield" accept="image/*" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3">Adicionar</button></form>
@forelse($teams as $t)
  <div class="flex items-center justify-between border border-[#4a2620] rounded-xl p-3 mb-2">
    <div class="flex items-center gap-3">
      @if($t->shield_path)<img src="{{ asset('storage/'.$t->shield_path) }}" alt="Escudo de {{ $t->name }}" class="w-10 h-10 object-contain">@else<span class="w-10 h-10 rounded border border-dashed border-[#4a2620]"></span>@endif
      <b>{{ $t->name }}</b><span class="text-[#a29587] text-sm">{{ $t->players_count }} atleta(s)</span></div>
    <div class="flex gap-4 items-center"><a class="text-[#f2536d]" href="{{ route('admin.teams.players.index', $t) }}">Elenco</a><a class="text-[#f2536d]" href="{{ route('admin.teams.edit', $t) }}">Editar</a>
      <form method="POST" action="{{ route('admin.teams.destroy', $t) }}" onsubmit="return confirm('Excluir a equipe e seu elenco?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form></div></div>
@empty<p class="border border-dashed border-[#4a2620] rounded-xl p-8 text-center text-[#a29587]">Nenhuma equipe ainda. Cadastre a primeira acima.</p>@endforelse
@endsection
