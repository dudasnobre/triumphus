@extends('layouts.triumphus')
@section('title', 'Usuários e perfis')
@section('content')
<a href="{{ route('admin.dashboard') }}" class="text-sm text-[#a29587] hover:text-white">← Painel</a>
<div class="mb-6 mt-2"><p class="text-xs font-black uppercase tracking-[0.24em] text-[#f2536d]">Acesso</p><h1 class="mt-2 text-4xl font-black uppercase italic">Usuários e perfis</h1>
  <p class="mt-2 max-w-2xl text-[#a29587]"><b class="text-white">Administrador</b> cadastra e edita tudo. <b class="text-white">Torcedor</b> só consulta e vota. Quem se cadastra pelo site entra sempre como torcedor.</p></div>

<div class="mb-5 grid gap-3 sm:grid-cols-3">
  <div class="surface-card p-4"><p class="text-xs uppercase tracking-wider text-[#a29587]">Usuários</p><p class="text-4xl font-black italic text-[#f2536d]">{{ $total }}</p></div>
  <div class="surface-card p-4"><p class="text-xs uppercase tracking-wider text-[#a29587]">Administradores</p><p class="text-4xl font-black italic text-[#f2536d]">{{ $admins }}</p></div>
  <div class="surface-card p-4"><p class="text-xs uppercase tracking-wider text-[#a29587]">Torcedores</p><p class="text-4xl font-black italic text-[#f2536d]">{{ $total - $admins }}</p></div>
</div>

<form method="GET" class="mb-5 flex flex-wrap gap-3">
  <input name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou e-mail" class="min-w-0 flex-1 rounded-xl border-[#5c3a33] bg-black text-white placeholder-[#8a7e72] focus:border-[#f2536d] focus:ring-[#f2536d]">
  <select name="role" class="rounded-xl border-[#5c3a33] bg-black text-white focus:border-[#f2536d] focus:ring-[#f2536d]"><option value="">Todos os perfis</option><option value="admin" @selected(request('role') === 'admin')>Administradores</option><option value="user" @selected(request('role') === 'user')>Torcedores</option></select>
  <button class="lime-button">Filtrar</button>
</form>

<div class="surface-card overflow-hidden">
@forelse($users as $u)
  <div class="flex flex-col gap-3 border-b border-[#4a2620] p-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
    <div><p class="font-black">{{ $u->name }} @if($u->is(auth()->user()))<span class="text-xs font-bold text-[#a29587]">(você)</span>@endif</p><p class="text-sm text-[#a29587]">{{ $u->email }}</p></div>
    <div class="flex items-center gap-3"><x-role-badge :user="$u" />
      @if(! $u->is(auth()->user()))
        <form method="POST" action="{{ route('admin.users.role', $u) }}" onsubmit="return confirm('{{ $u->isAdmin() ? 'Tornar este usuário torcedor (somente consulta)?' : 'Dar acesso total de administrador a este usuário?' }}')">@csrf @method('PATCH')
          <input type="hidden" name="role" value="{{ $u->isAdmin() ? 'user' : 'admin' }}">
          <button class="{{ $u->isAdmin() ? 'dark-button' : 'lime-button' }} px-4 py-2 text-xs">{{ $u->isAdmin() ? 'Tornar torcedor' : 'Tornar admin' }}</button></form>
      @endif
    </div>
  </div>
@empty<p class="px-5 py-12 text-center text-[#a29587]">Nenhum usuário encontrado.</p>@endforelse
</div>
<div class="mt-5">{{ $users->links() }}</div>
@endsection
