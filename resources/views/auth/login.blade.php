@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<h1 class="text-2xl font-extrabold text-[#071f4d]">Welcome Back</h1>
<p class="mt-1 text-sm text-slate-500">Sanan Battery Traders — staff login</p>
@if(session('status'))<div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
  @csrf
  <div><label class="label" for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input">
    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
  <div><label class="label" for="password">Password</label>
    <input id="password" name="password" type="password" required class="input">
    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
  <div class="flex items-center justify-between text-sm">
    <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600"> Remember me</label>
    <a href="{{ route('password.request') }}" class="font-semibold text-emerald-700 hover:underline">Forgot password?</a>
  </div>
  <button class="btn-primary w-full py-3">Login</button>
  <a href="{{ route('home') }}" class="block text-center text-sm font-semibold text-slate-500 hover:text-[#071f4d]">← Homepage</a>
</form>
@endsection
