@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<h1 class="text-2xl font-extrabold text-[#071f4d]">Forgot Password</h1>
<p class="mt-1 text-sm text-slate-500">Email likhen, reset link bhej diya jayega.</p>
@if(session('status'))<div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">@csrf
  <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="input">
  @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
  <button class="btn-primary w-full py-3">Send Reset Link</button>
  <a href="{{ route('login') }}" class="block text-center text-sm font-semibold text-slate-500">← Back to Login</a>
</form>
@endsection
