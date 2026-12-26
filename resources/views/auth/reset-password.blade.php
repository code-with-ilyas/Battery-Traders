@extends('layouts.guest')
@section('title', 'Reset Password')
@section('content')
<h1 class="text-2xl font-extrabold text-[#071f4d]">Reset Password</h1>
<form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">@csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email', $email) }}" required class="input"></div>
  <div><label class="label">New Password</label><input name="password" type="password" required class="input"></div>
  <div><label class="label">Confirm Password</label><input name="password_confirmation" type="password" required class="input"></div>
  @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
  <button class="btn-primary w-full py-3">Reset Password</button>
</form>
@endsection
