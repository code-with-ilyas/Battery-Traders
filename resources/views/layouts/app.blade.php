<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') — Sanan Battery Traders</title>
<link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
  .sb{background:#041a33;border-right:2px solid #059669}
  .sb-brand{margin:14px 14px 6px;background:#0a2c52;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:14px;display:flex;align-items:center;gap:12px}
  .sb-logo{width:64px;height:64px;flex:0 0 64px;border-radius:9999px;background:#fff;object-fit:contain;box-shadow:0 0 0 2px rgba(52,211,153,.55),0 6px 16px rgba(0,0,0,.35)}
  .sb-name{color:#fff;font-weight:800;font-size:16px;line-height:1.25}
  .sb-sub{color:#34d399;font-size:12.5px;line-height:1.35;margin-top:2px}
  .sb-menu{color:#7d93b2;font-size:11px;font-weight:700;letter-spacing:.18em;padding:14px 22px 6px}
  .sb .nav-link{border-radius:10px}
  .sb .nav-link.active{background:#06332e;color:#34d399;font-weight:700;box-shadow:inset 3px 0 0 #10b981}
  .sb-user{margin:14px;background:#0a2c52;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:12px 14px;display:flex;align-items:center;gap:11px}
  .sb-avatar{width:42px;height:42px;flex:0 0 42px;border-radius:9999px;background:#059669;color:#fff;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center}
  .sb-logout{color:#9db4d0;font-size:12px;background:none;border:0;padding:0;cursor:pointer}
  .sb-logout:hover{color:#fff;text-decoration:underline}
</style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<div class="flex min-h-screen">
  <aside class="sb fixed inset-y-0 left-0 z-30 hidden w-64 flex-col lg:flex">
    <div class="sb-brand">
      <img src="{{ asset('images/logo-circle.svg') }}" alt="Sanan Battery Traders" class="sb-logo">
      <div class="min-w-0">
        <p class="sb-name">Sanan Battery<br>Traders</p>
        <p class="sb-sub">Battery Management<br>System</p>
      </div>
    </div>
    <p class="sb-menu">MAIN MENU</p>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-5">
      <a href="{{ route('home') }}" class="nav-link"><span>⌂</span> Homepage</a>
      @can('dashboard.view')<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>▦</span> Dashboard</a>@endcan
      @can('users.view')<a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><span>👥</span> Users</a>@endcan
      @can('roles.view')<a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"><span>🛡</span> Roles & Permissions</a>@endcan
      <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><span>◉</span> My Profile</a>
    </nav>
    @php $initials = collect(explode(' ', trim(auth()->user()->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join(''); @endphp
    <div class="sb-user">
      <span class="sb-avatar">{{ $initials ?: 'U' }}</span>
      <div class="min-w-0">
        <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}" class="text-xs" style="color:#9db4d0">@csrf
          <span style="color:#34d399">●</span> Online • <button type="submit" class="sb-logout">Logout</button>
        </form>
      </div>
    </div>
  </aside>
  <div class="min-w-0 flex-1 lg:pl-64">
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
      <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo-circle.svg') }}" class="h-11 w-11 rounded-full object-contain lg:hidden" alt="Sanan Battery Traders">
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
