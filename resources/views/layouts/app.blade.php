<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')<style>[x-cloak]{display:none!important}</style></head>
<body class="min-h-screen bg-[#000000] text-[#ffffff] antialiased">
  @include('partials.nav')
  <main class="mx-auto min-h-[calc(100vh-13rem)] max-w-4xl px-5 pb-14 pt-24">
    @isset($header)<h1 class="mb-6 text-4xl font-black uppercase italic text-white">{{ $header }}</h1>@endisset
    @include('partials.flash')
    <div class="space-y-6 [&_label]:text-[#f1ebe4] [&_input]:border-[#5c3a33] [&_input]:bg-[#000000] [&_input]:text-white [&_.bg-white]:!bg-[#2c0703] [&_.bg-white]:!border [&_.bg-white]:!border-[#4a2620] [&_*]:text-inherit [&_h2]:!text-white [&_p]:!text-[#a29587]">{{ $slot }}</div>
  </main>
  @include('partials.footer')
</body>
</html>
