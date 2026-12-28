@extends('layouts.app')
@section('title', 'Roles & Permissions')
@section('content')
<div class="index-page">
<div class="grid gap-5 lg:grid-cols-2">
@foreach($roles as $role)
  <div class="card p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="text-lg font-extrabold text-[#071f4d]">{{ $role->name }}</h2>
      <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $role->users_count }} users • {{ $role->permissions->count() }} permissions</span>
    </div>
    <div class="mt-4 flex flex-wrap gap-1.5">
      @foreach($role->permissions->sortBy('name') as $permission)
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600">{{ $permission->name }}</span>
      @endforeach
    </div>
  </div>
@endforeach
</div>
</div>
@endsection
