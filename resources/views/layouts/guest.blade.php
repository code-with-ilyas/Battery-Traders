<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Login') — Sanan Battery Traders</title>
<link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#071f4d] antialiased">
<div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center p-4">
  <div class="grid w-full overflow-hidden rounded-3xl bg-white shadow-2xl lg:grid-cols-2">
    <div class="hidden flex-col items-center justify-center bg-gradient-to-br from-white to-emerald-50 p-10 lg:flex">
      <img src="{{ asset('images/logo.svg') }}" alt="Sanan Battery Traders" class="w-full max-w-md object-contain">
      <p class="mt-4 text-center text-sm font-medium text-slate-600">Battery Sales • Old Battery Exchange • Warranty</p>
      <a href="{{ route('home') }}" class="btn-light mt-6">← Homepage</a>
    </div>
    <div class="p-6 sm:p-10">
      <img src="{{ asset('images/logo.svg') }}" alt="" class="mx-auto mb-4 h-24 object-contain lg:hidden">
      @yield('content')
    </div>
  </div>
</div>
</body></html>
