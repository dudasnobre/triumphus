@extends('layouts.triumphus')
@section('title', $c->exists ? 'Editar campeonato' : 'Novo campeonato')
@section('content')
<h1 class="text-5xl font-black italic uppercase mb-6">{{ $c->exists ? 'Editar campeonato' : 'Novo campeonato' }}</h1>
<form method="POST" action="{{ $c->exists ? route('admin.championships.update', $c) : route('admin.championships.store') }}" class="grid gap-4 max-w-xl">
  @csrf @if($c->exists) @method('PUT') @endif
  <label>Nome<input name="name" value="{{ old('name', $c->name) }}" required class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Esporte<select name="sport" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">
    @foreach(['futsal' => 'Futsal', 'volei' => 'Voleibol'] as $k => $v)<option value="{{ $k }}" @selected(old('sport', $c->sport) === $k)>{{ $v }}</option>@endforeach</select></label>
  <label>Gênero<select name="gender" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">@foreach(['masculino' => 'Masculino', 'feminino' => 'Feminino'] as $k => $v)<option value="{{ $k }}" @selected(old('gender', $c->gender ?: 'masculino') === $k)>{{ $v }}</option>@endforeach</select></label>
  <label>Situação<select name="status" class="w-full bg-black border border-[#4a2620] rounded-lg p-3">
    @foreach(['draft' => 'Rascunho', 'published' => 'Publicado', 'finished' => 'Encerrado'] as $k => $v)<option value="{{ $k }}" @selected(old('status', $c->status ?: 'draft') === $k)>{{ $v }}</option>@endforeach</select></label>
  <div class="grid grid-cols-2 gap-4">
    <label>Início<input type="date" name="starts_on" value="{{ old('starts_on', optional($c->starts_on)->format('Y-m-d')) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
    <label>Fim<input type="date" name="ends_on" value="{{ old('ends_on', optional($c->ends_on)->format('Y-m-d')) }}" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label></div>
  @if($errors->any())<ul class="text-red-400 text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
  <button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3 justify-self-start">Salvar campeonato</button>
</form>
@if($c->exists)
<div class="mt-12 border-t border-[#4a2620] pt-8">
  <h2 class="text-3xl font-extrabold uppercase mb-4">Gerenciar</h2>
  <div class="flex flex-wrap gap-3 mb-8">
    <a class="rounded-full border border-[#4a2620] px-5 py-2 hover:border-[#f2536d]" href="{{ route('admin.championships.teams.index', $c) }}">Equipes e elencos</a>
    <a class="rounded-full border border-[#4a2620] px-5 py-2 hover:border-[#f2536d]" href="{{ route('admin.championships.games.index', $c) }}">Partidas</a>
    <a class="rounded-full border border-[#4a2620] px-5 py-2 hover:border-[#f2536d]" href="{{ route('admin.championships.gallery.index', $c) }}">Galeria</a>
    @if($c->status !== 'draft')<a class="rounded-full border border-[#4a2620] px-5 py-2 hover:border-[#f2536d]" href="{{ route('championships.show', $c) }}">Ver página pública</a>@endif
  </div>
  <h3 class="text-2xl font-extrabold uppercase mb-2">Chaveamento eliminatório</h3>
  <p class="text-[#a29587] text-sm mb-3">Marque as equipes na ordem de cabeça de chave. Gerar de novo apaga o chaveamento anterior.</p>
  <form method="POST" action="{{ route('admin.championships.bracket', $c) }}" onsubmit="return confirm('Gerar chaveamento? Os jogos de mata-mata atuais serão apagados.')">@csrf
    @forelse($c->teams()->orderBy('name')->get() as $t)<label class="flex gap-2 py-1"><input type="checkbox" name="teams[]" value="{{ $t->id }}"> {{ $t->name }}</label>
    @empty<p class="text-[#a29587]">Cadastre equipes primeiro.</p>@endforelse
    <button class="mt-4 rounded-full bg-[#890620] text-white font-bold px-5 py-3">Gerar chaveamento</button></form>
</div>
@endif
@endsection
