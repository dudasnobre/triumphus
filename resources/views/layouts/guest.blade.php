<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')<style>[x-cloak]{display:none!important}</style></head>
<body class="min-h-screen bg-[#000000] text-[#ffffff] antialiased">
  @include('partials.nav')
  <main class="mx-auto min-h-[calc(100vh-13rem)] max-w-md px-5 pb-14 pt-28">
    @include('partials.flash')
    <div class="surface-card p-7 text-[#f1ebe4]">{{ $slot }}</div>
  </main>
  @include('partials.footer')
</body>
</html>
