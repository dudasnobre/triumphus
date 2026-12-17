@extends('layouts.triumphus')
@section('title', 'Cards de jogadores')
@section('content')
@php($in = 'mt-1 w-full rounded-xl border-[#5c3a33] bg-black p-3 text-white focus:border-[#f2536d] focus:ring-[#f2536d]')
<a href="{{ route('admin.dashboard') }}" class="text-sm text-[#a29587] hover:text-white">← Painel</a>
<div class="mb-6 mt-2 flex flex-wrap items-end justify-between gap-4">
  <div><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Elencos</p><h1 class="mt-2 text-4xl font-black uppercase italic md:text-5xl">Cards de jogadores</h1>
    <p class="mt-2 max-w-2xl text-[#a29587]">Cada jogador cadastrado vira um card no site. Escolha o time, cadastre nome, posição, número e foto.</p></div>
  <a href="{{ route('admin.teams.create') }}" class="lime-button">Cadastrar meu time</a>
</div>

@if($teams->isEmpty())
  <div class="rounded-2xl border border-dashed border-[#4a2620] p-12 text-center"><p class="text-lg font-bold">Você ainda não cadastrou nenhum time</p><p class="mt-2 text-[#a29587]">Cadastre o seu time primeiro. Depois é só adicionar os jogadores.</p><a href="{{ route('admin.teams.create') }}" class="lime-button mt-5">Cadastrar time</a></div>
@else
  <div class="-mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1">
    @foreach($teams as $t)<a href="{{ route('admin.cards.index', ['team_id' => $t->id]) }}" class="whitespace-nowrap rounded-full border px-4 py-2 text-sm font-bold {{ $t->id === $team->id ? 'border-[#890620] bg-[#890620] text-white' : 'border-[#4a2620] text-[#a29587] hover:text-white' }}">{{ $t->name }} <span class="opacity-70">({{ $t->players_count }})</span></a>@endforeach
  </div>

  <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
    <form method="POST" action="{{ route('admin.players.store') }}" enctype="multipart/form-data" class="surface-card h-fit space-y-3 p-5">@csrf
      <input type="hidden" name="team_id" value="{{ $team->id }}"><input type="hidden" name="from_cards" value="1">
      <h2 class="text-2xl font-black uppercase italic">Novo jogador<br><span class="text-sm font-bold normal-case not-italic text-[#a29587]">no time {{ $team->name }}</span></h2>
      <label class="block text-sm font-bold">Nome completo *<input name="name" required maxlength="80" value="{{ old('name') }}" class="{{ $in }}"></label>
      <div class="grid grid-cols-2 gap-3">
        <label class="block text-sm font-bold">Apelido<input name="nickname" maxlength="60" value="{{ old('nickname') }}" class="{{ $in }}"></label>
        <label class="block text-sm font-bold">Nº camisa<input type="number" name="number" min="0" max="99" value="{{ old('number') }}" class="{{ $in }}"></label>
      </div>
      <label class="block text-sm font-bold">Posição<input name="position" list="positions" maxlength="30" placeholder="Goleiro, Ala, Levantadora..." value="{{ old('position') }}" class="{{ $in }}">
        <datalist id="positions">@foreach(['Goleiro','Fixo','Ala','Pivô','Zagueiro','Lateral','Meio-campo','Atacante','Levantador(a)','Ponteiro','Central','Oposto','Líbero'] as $p)<option value="{{ $p }}">@endforeach</datalist></label>
      <div class="grid grid-cols-2 gap-3">
        <label class="block text-sm font-bold">Função<select name="role" class="{{ $in }}">@foreach(['Jogador','Capitão','Técnico/Comissão'] as $r)<option>{{ $r }}</option>@endforeach</select></label>
        <label class="block text-sm font-bold">Situação<select name="status" class="{{ $in }}"><option value="active">Ativo</option><option value="injured">Lesionado</option><option value="suspended">Suspenso</option></select></label>
      </div>
      <label class="block text-sm font-bold">Foto (até 2 MB)<input type="file" name="photo" accept="image/*" class="{{ $in }}"></label>
      <button class="lime-button w-full">Criar card do jogador</button>
    </form>

    <section>
      <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><h2 class="text-2xl font-black uppercase italic">{{ $team->name }} <span class="text-sm font-bold normal-case not-italic text-[#a29587]">{{ \App\Support\Modality::label($team->sport, $team->gender) }} · {{ $players->count() }} jogador(es)</span></h2>
        <a href="{{ route('admin.teams.edit', $team) }}" class="dark-button px-4 py-2 text-xs">Editar time</a></div>
      @if($players->isEmpty())
        <div class="rounded-2xl border border-dashed border-[#4a2620] p-12 text-center text-[#a29587]">Nenhum jogador neste time. Preencha o formulário ao lado para criar o primeiro card.</div>
      @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">@foreach($players as $pl)<x-player-card :player="$pl->setRelation('team', $team)" :admin="true" />@endforeach</div>
      @endif
    </section>
  </div>
@endif
@endsection
