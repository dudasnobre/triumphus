@extends('layouts.triumphus')
@section('title', 'Cadastrar atleta')
@section('content')
<a href="{{ route('admin.players.index') }}" class="text-sm text-[#a29587]">← Atletas</a>
<h1 class="mb-6 mt-3 text-4xl font-black uppercase italic">Cadastrar atleta</h1>
<form method="POST" action="{{ route('admin.players.store') }}" enctype="multipart/form-data" class="surface-card grid max-w-3xl gap-4 p-6 md:grid-cols-2">@csrf
  <label class="text-sm font-bold md:col-span-2">Time<select name="team_id" required class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3">@foreach($teams as $team)<option value="{{ $team->id }}">{{ $team->name }} · {{ $team->championship?->name }}</option>@endforeach</select></label>
  <label class="text-sm font-bold">Nome completo<input name="name" value="{{ old('name') }}" required maxlength="80" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Apelido<input name="nickname" value="{{ old('nickname') }}" maxlength="60" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Número da camisa<input type="number" name="number" min="0" max="99" value="{{ old('number') }}" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Posição<select name="position" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3">@foreach(['Goleiro','Zagueiro','Lateral','Meio-campo','Atacante','Levantador','Ponta','Central','Líbero'] as $position)<option>{{ $position }}</option>@endforeach</select></label>
  <label class="text-sm font-bold">Função / Cargo<select name="role" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="Jogador">Jogador</option><option value="Capitão">Capitão</option><option value="Técnico">Técnico</option><option value="Comissão">Comissão</option></select></label>
  <label class="text-sm font-bold">Status<select name="status" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="active">Ativo</option><option value="injured">Lesionado</option><option value="suspended">Suspenso</option></select></label>
  <label class="text-sm font-bold md:col-span-2">Foto<input type="file" name="photo" accept="image/*" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  @include('partials.errors')
  <button class="lime-button md:col-span-2 md:justify-self-start">Salvar atleta</button>
</form>
@endsection
