<footer class="border-t border-[#4a2620] bg-[#000000]">
  <div class="mx-auto grid max-w-7xl gap-8 px-5 py-10 text-sm text-[#a29587] md:grid-cols-3 lg:px-8">
    <div><p class="text-lg font-black uppercase italic tracking-[0.12em] text-white">{{ config('app.name') }}</p><p class="mt-2">A paixão pelo esporte, em movimento.</p></div>
    <nav class="grid gap-2" aria-label="Rodapé"><a class="hover:text-[#f2536d]" href="{{ route('live.index') }}">Ao Vivo</a><a class="hover:text-[#f2536d]" href="{{ route('games.index') }}">Jogos</a><a class="hover:text-[#f2536d]" href="{{ route('teams.index') }}">Times &amp; Elencos</a></nav>
    <p class="md:text-right">© {{ date('Y') }} {{ config('app.name') }}<br><span class="uppercase tracking-[0.18em] text-[#a29587]">Futsal · Vôlei · Competições</span></p>
  </div>
</footer>
