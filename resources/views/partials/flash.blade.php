@php($toasts = array_filter([
    ['success', 'border-[#a29587]/50 bg-[#a29587]/15 text-white', session('success') ?? session('status')],
    ['error', 'border-red-500/40 bg-[#f2536d]/10 text-red-300', session('error')],
    ['warning', 'border-amber-400/40 bg-amber-400/10 text-amber-200', session('warning')],
], fn ($t) => filled($t[2]) && ! in_array($t[2], ['verification-link-sent', 'password-updated', 'profile-updated'])))
@if($toasts || (isset($errors) && $errors->any() && ! request()->routeIs('login', 'register')))
<div class="mb-6 space-y-3" aria-live="polite">
  @foreach($toasts as [$kind, $cls, $msg])
    <div role="status" x-data="{ show: true }" x-show="show" class="flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm font-bold {{ $cls }}"><span>{{ $msg }}</span><button type="button" @click="show = false" class="opacity-70 hover:opacity-100" aria-label="Fechar">✕</button></div>
  @endforeach
  @if(isset($errors) && $errors->any() && ! request()->routeIs('login', 'register'))
    <div role="alert" class="rounded-xl border border-red-500/40 bg-[#f2536d]/10 px-4 py-3 text-sm text-red-300">
      <p class="font-black">Confira os campos abaixo:</p>
      <ul class="mt-1 list-disc pl-5 font-semibold">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif
</div>
@endif
