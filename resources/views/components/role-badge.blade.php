@props(['user' => auth()->user()])
@if($user)
  @if($user->isAdmin())
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full bg-[#890620] px-3 py-1 text-[11px] font-black uppercase tracking-widest text-white']) }} title="Acesso total: cadastra e edita times, jogadores e jogos">
      <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1l2.4 4.9 5.4.8-3.9 3.8.9 5.4L10 13.3 5.2 15.9l.9-5.4L2.2 6.7l5.4-.8z"/></svg>Administrador</span>
  @else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border border-[#a29587]/60 px-3 py-1 text-[11px] font-black uppercase tracking-widest text-[#a29587]']) }} title="Somente consulta: acompanha jogos e vota no craque">
      <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 4C5 4 1.7 8 1 10c.7 2 4 6 9 6s8.3-4 9-6c-.7-2-4-6-9-6zm0 9a3 3 0 110-6 3 3 0 010 6z"/></svg>Torcedor · só consulta</span>
  @endif
@endif
