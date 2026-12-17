@extends('layouts.triumphus')
@section('title', 'Galeria')
@section('content')
<a href="{{ route('admin.championships.edit', $c) }}" class="text-[#a29587]">← {{ $c->name }}</a>
<h1 class="text-5xl font-black italic uppercase mb-6">Galeria</h1>
@include('partials.errors')
<form method="POST" action="{{ route('admin.championships.gallery.store', $c) }}" enctype="multipart/form-data" class="grid md:grid-cols-[2fr_2fr_auto] gap-3 mb-8 items-end">@csrf
  <label>Foto (até 4 MB)<input type="file" name="photo" accept="image/*" required class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label>
  <label>Legenda<input name="caption" maxlength="140" class="w-full bg-black border border-[#4a2620] rounded-lg p-3"></label><button class="rounded-full bg-[#890620] text-white font-bold px-5 py-3">Enviar</button></form>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3">
@forelse($items as $i)<figure class="border border-[#4a2620] rounded-xl overflow-hidden"><img src="{{ asset('storage/'.$i->path) }}" alt="{{ $i->caption ?? 'Foto do campeonato' }}" class="w-full aspect-square object-cover" loading="lazy">
  <figcaption class="p-2 text-sm flex justify-between gap-2"><span>{{ $i->caption }}</span><form method="POST" action="{{ route('admin.gallery.destroy', $i) }}">@csrf @method('DELETE')<button class="text-red-400">Remover</button></form></figcaption></figure>
@empty<p class="col-span-full border border-dashed border-[#4a2620] rounded-xl p-8 text-center text-[#a29587]">Nenhuma foto cadastrada.</p>@endforelse</div>
@endsection
