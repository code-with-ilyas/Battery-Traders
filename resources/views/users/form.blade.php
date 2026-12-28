@extends('layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Add User')
@section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $user->exists ? 'Edit User' : 'Add User' }}</h2><p class="form-sub">User ki maloomat aur role — sab ek hi screen par</p></div><div class="form-actions"><a href="{{ route('users.index') }}" class="btn-cancel-red"><x-btn-icon name="x" /> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check" /> Save</button></div></div>

  <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" id="mainForm" class="form-card form-grid form-cols-3">
    @csrf @if($user->exists)@method('PUT')@endif
    <div><label class="label">Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email', $user->email) }}" required class="input"></div>
      <div><label class="label">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="input"></div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div><label class="label">Password {{ $user->exists ? '(khali = purana)' : '' }}</label><input name="password" type="password" class="input" {{ $user->exists ? '' : 'required' }}></div>
      <div><label class="label">Confirm Password</label><input name="password_confirmation" type="password" class="input"></div>
    </div>
    <div><label class="label">Role</label>
      <select name="role" required class="input">
        @foreach($roles as $role)<option value="{{ $role }}" @selected(old('role', $user->getRoleNames()->first()) === $role)>{{ $role }}</option>@endforeach
      </select></div>
    <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-slate-300 text-emerald-600"> Active</label>
    
  </form>
</div>
@endsection
