<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') — Sanan Battery Traders</title>
<link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<div class="flex min-h-screen">
  <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-[#071f4d] lg:flex">
    <div class="border-b border-white/10 bg-white px-5 py-4">
      <img src="{{ asset('images/logo.svg') }}" alt="Sanan Battery Traders" class="mx-auto h-20 w-full object-contain">
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
      <a href="{{ route('home') }}" class="nav-link"><span>⌂</span> Homepage</a>
      @can('dashboard.view')<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>▦</span> Dashboard</a>@endcan
      @can('users.view')<a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><span>👥</span> Users</a>@endcan
      @can('roles.view')<a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"><span>🛡</span> Roles & Permissions</a>@endcan
      <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><span>◉</span> My Profile</a>
    </nav>
    <div class="border-t border-white/10 p-4 text-white">
      <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
      <p class="truncate text-xs text-blue-200">{{ auth()->user()->getRoleNames()->join(', ') }}</p>
      <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf
        <button class="w-full rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold hover:bg-red-700">Logout</button>
      </form>
    </div>
  </aside>
  <div class="min-w-0 flex-1 lg:pl-64">
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
      <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo.svg') }}" class="h-10 w-16 object-contain lg:hidden" alt="">
          <div><h1 class="text-lg font-bold text-[#071f4d]">@yield('title', 'Dashboard')</h1>
          <p class="text-xs text-slate-500">Sanan Battery Traders</p></div>
        </div>
        <div class="flex items-center gap-2">
          <a href="{{ route('home') }}" class="btn-light hidden sm:inline-flex">Homepage</a>
          <a href="{{ route('profile.edit') }}" class="btn-light">{{ auth()->user()->name }}</a>
        </div>
      </div>
      <nav class="flex gap-2 overflow-x-auto px-4 pb-3 lg:hidden">
        <a href="{{ route('dashboard') }}" class="btn-light">Dashboard</a>
        @can('users.view')<a href="{{ route('users.index') }}" class="btn-light">Users</a>@endcan
        @can('roles.view')<a href="{{ route('roles.index') }}" class="btn-light">Roles</a>@endcan
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-light text-red-600">Logout</button></form>
      </nav>
    </header>
    <main class="mx-auto max-w-[1500px] p-4 sm:p-6">
      @if(session('success'))<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
</body></html>
