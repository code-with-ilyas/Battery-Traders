@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="overflow-hidden rounded-3xl bg-gradient-to-r from-[#071f4d] to-emerald-800 p-6 text-white shadow-sm sm:p-8">
  <p class="text-sm font-medium text-emerald-300">{{ now()->format('l, d-m-Y') }}</p>
  <h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">Welcome, {{ auth()->user()->name }}</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">{{ $company }} ka system tayyar ho raha hai. Phase 1 mein login, roles aur permissions mukammal hain — products, sales aur exchange agle phases mein ayenge.</p>
</div>
<div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
  @foreach([['Total Users',$usersCount,'👥'],['Active Users',$activeUsers,'✓'],['Roles',$rolesCount,'🛡️'],['Permissions',$permissionsCount,'🔑']] as [$label,$value,$icon])
  <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><span class="text-xl">{{ $icon }}</span></div>
  <p class="mt-2 text-3xl font-extrabold text-[#071f4d]">{{ $value }}</p></div>
  @endforeach
</div>
<div class="card mt-6 p-6">
  <h3 class="font-bold text-[#071f4d]">Aap ka Role</h3>
  <p class="mt-2 text-sm text-slate-600">{{ auth()->user()->getRoleNames()->join(', ') }} — aap ko sirf wohi pages nazar ayenge jin ki permission aap ke role ko hai.</p>
  <div class="mt-4 flex flex-wrap gap-2">
    @can('users.view')<a href="{{ route('users.index') }}" class="btn-primary">Users dekhen</a>@endcan
    @can('roles.view')<a href="{{ route('roles.index') }}" class="btn-light">Roles & Permissions</a>@endcan
    <a href="{{ route('home') }}" class="btn-light">Homepage</a>
  </div>
</div>
@endsection
