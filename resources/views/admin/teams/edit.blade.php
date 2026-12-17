@extends('layouts.triumphus')
@section('title', 'Editar time')
@section('content')
<a href="{{ route('admin.teams.index') }}" class="text-sm text-[#a29587] hover:text-white">← Times</a>
<h1 class="mb-2 mt-3 text-4xl font-black uppercase italic">Editar time</h1>
<p class="mb-6 text-[#a29587]">O time cadastrado aparece no site. Em seguida você cadastra os jogadores e eles ganham cards.</p>
<form method="POST" action="{{ route('admin.teams.update', $team) }}" enctype="multipart/form-data" class="surface-card grid max-w-3xl gap-4 p-6 md:grid-cols-2">@csrf @method('PUT')
  @include('admin.teams._form')
  <button class="lime-button md:col-span-2 md:justify-self-start">Salvar time</button>
</form>
@endsection
