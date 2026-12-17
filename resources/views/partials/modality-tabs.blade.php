@php($tabs = ['' => 'Todas'] + \App\Support\Modality::labels())
<nav class="-mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1" aria-label="Filtrar por modalidade">
  @foreach($tabs as $key => $label)
    <a href="{{ request()->url() }}{{ $key ? '?modalidade='.$key : '' }}" class="whitespace-nowrap rounded-full border px-4 py-2 text-sm font-bold transition {{ ($mod ?? null) === ($key ?: null) ? 'border-[#890620] bg-[#890620] text-white' : 'border-[#4a2620] text-[#a29587] hover:border-[#a29587] hover:text-white' }}">{{ $label }}</a>
  @endforeach
</nav>
