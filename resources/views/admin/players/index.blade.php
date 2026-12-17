@extends('layouts.triumphus')
@section('title', 'Elenco')
@section('content')
<a href="{{ route('admin.championships.teams.index', $team->championship_id) }}" class="text-[#a29587]">← Equipes</a>
<h1 class="text-5xl font-black italic uppercase mb-6">Elenco · {{ $team->name }}</h1>
@include('partials.errors')
<form method="POST" action="{{ route('admin.teams.players.store', $team) }}" enctype="multipart/form-data" class="grid md:grid-cols-5 gap-3 mb-8 items-end">@csrf
  <label class="md:col-span-2">Nome<input name="name" required maxlength="80" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Número<input type="number" name="number" min="0" max="99" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Posição<input name="position" maxlength="20" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Foto<input type="file" name="photo" accept="image/*" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3 md:col-span-5 justify-self-start">Adicionar atleta</button></form>
@forelse($players as $p)
  <div class="flex items-center justify-between border border-[#4a2620] rounded-xl p-3 mb-2">
    <div class="flex items-center gap-3">
      @if($p->photo_path)<img src="{{ asset('storage/'.$p->photo_path) }}" alt="Foto de {{ $p->name }}" class="w-10 h-10 rounded-full object-cover">@else<span class="w-10 h-10 rounded-full border border-dashed border-[#4a2620]"></span>@endif
      <b class="text-[#f2536d] text-xl w-8">{{ $p->number }}</b><span>{{ $p->name }}</span><span class="text-[#a29587] text-sm">{{ $p->position }}</span></div>
    <div class="flex gap-4"><a class="text-[#f2536d]" href="{{ route('admin.players.edit', $p) }}">Editar</a>
      <form method="POST" action="{{ route('admin.players.destroy', $p) }}" onsubmit="return confirm('Excluir atleta?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form></div></div>
@empty<p class="border border-dashed border-[#4a2620] rounded-xl p-8 text-center text-[#a29587]">Elenco vazio. Cadastre os atletas reais da equipe.</p>@endforelse
@endsection
