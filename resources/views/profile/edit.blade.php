@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="mx-auto grid max-w-4xl gap-5 lg:grid-cols-2">
  <div class="card p-6"><h2 class="font-bold text-[#071f4d]">Profile</h2>
    <p class="mt-1 text-sm text-slate-500">Role: {{ $user->getRoleNames()->join(', ') }}</p>
    <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">@csrf @method('PUT')
      <div><label class="label">Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
      <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email', $user->email) }}" required class="input"></div>
      <div><label class="label">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="input"></div>
      <button class="btn-primary">Save Changes</button>
    </form></div>
  <div class="card p-6"><h2 class="font-bold text-[#071f4d]">Change Password</h2>
    <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">@csrf @method('PUT')
      <div><label class="label">Current Password</label><input name="current_password" type="password" required class="input"></div>
      <div><label class="label">New Password</label><input name="password" type="password" required class="input"></div>
      <div><label class="label">Confirm Password</label><input name="password_confirmation" type="password" required class="input"></div>
      <button class="btn-navy">Change Password</button>
    </form></div>
</div>
@endsection
