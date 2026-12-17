@extends('layouts.triumphus')
@section('title', 'Campeonatos')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <h1 class="text-5xl font-black italic uppercase">Campeonatos</h1>
  <a href="{{ route('admin.championships.create') }}" class="rounded-full bg-[#890620] text-white font-bold px-5 py-3">Novo campeonato</a>
</div>
<form method="GET" class="mb-4"><input name="q" value="{{ request('q') }}" placeholder="Buscar campeonato" class="w-full md:w-80 bg-black border border-[#4a2620] rounded-full px-4 py-2"></form>
@forelse($items as $c)
  <div class="flex items-center justify-between border border-[#4a2620] rounded-xl p-4 mb-2">
    <div><b>{{ $c->name }}</b> <span class="text-[#a29587] text-sm">· {{ $c->sport }} · {{ $c->status }}</span></div>
    <div class="flex gap-3 items-center">
      <a class="text-[#f2536d]" href="{{ route('admin.championships.edit', $c) }}">Editar</a>
      <form method="POST" action="{{ route('admin.championships.destroy', $c) }}" onsubmit="return confirm('Excluir este campeonato e todos os seus dados?')">@csrf @method('DELETE')<button class="text-red-400">Excluir</button></form>
    </div></div>
@empty
  <p class="border border-dashed border-[#4a2620] rounded-xl p-8 text-center text-[#a29587]">Nenhum campeonato ainda. Crie o primeiro para começar.</p>
@endforelse
{{ $items->links() }}
@endsection
