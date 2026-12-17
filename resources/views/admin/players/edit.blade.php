@extends('layouts.triumphus')
@section('title', 'Editar atleta')
@section('content')
<a href="{{ route('admin.players.index') }}" class="text-sm text-[#a29587]">← Atletas</a>
<h1 class="mb-6 mt-3 text-4xl font-black uppercase italic">Editar atleta</h1>
<form method="POST" action="{{ route('admin.players.update', $player) }}" enctype="multipart/form-data" class="surface-card grid max-w-3xl gap-4 p-6 md:grid-cols-2">@csrf @method('PUT')
  <label class="text-sm font-bold md:col-span-2">Transferir para o time<select name="team_id" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3">@foreach($teams as $team)<option value="{{ $team->id }}" @selected(old('team_id',$player->team_id)===$team->id)>{{ $team->name }} · {{ $team->championship?->name }}</option>@endforeach</select></label>
  <label class="text-sm font-bold">Nome completo<input name="name" value="{{ old('name',$player->name) }}" required maxlength="80" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Apelido<input name="nickname" value="{{ old('nickname',$player->nickname) }}" maxlength="60" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Número da camisa<input type="number" name="number" min="0" max="99" value="{{ old('number',$player->number) }}" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Posição<input name="position" value="{{ old('position',$player->position) }}" maxlength="30" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Função / Cargo<input name="role" value="{{ old('role',$player->role) }}" maxlength="30" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  <label class="text-sm font-bold">Status<select name="status" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"><option value="active" @selected(old('status',$player->status)==='active')>Ativo</option><option value="injured" @selected(old('status',$player->status)==='injured')>Lesionado</option><option value="suspended" @selected(old('status',$player->status)==='suspended')>Suspenso</option></select></label>
  <label class="text-sm font-bold md:col-span-2">Nova foto<input type="file" name="photo" accept="image/*" class="mt-2 w-full rounded-xl border-[#5c3a33] bg-[#000000] p-3"></label>
  @include('partials.errors')
  <button class="lime-button md:col-span-2 md:justify-self-start">Salvar alterações</button>
</form>
@endsection
