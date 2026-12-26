@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<h1>Welcome Back</h1>
<p class="sub">Sanan Battery Traders — staff login</p>
@if(session('status'))<div class="status">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}">
  @csrf
  <div><label class="label" for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email', env('SUPER_ADMIN_EMAIL', 'admin@sananbattery.local')) }}" required autofocus class="input">
    @error('email')<p class="err">{{ $message }}</p>@enderror</div>
  <div><label class="label" for="password">Password</label>
    <input id="password" name="password" type="password" required class="input">
    @error('password')<p class="err">{{ $message }}</p>@enderror</div>
  <div class="row">
    <label><input type="checkbox" name="remember"> Remember me</label>
    <a href="{{ route('password.request') }}">Forgot password?</a>
  </div>
  <button class="btn">Login</button>
</form>
@unless(app()->environment('production'))
<div class="detail">
  <b>Login Detail (local):</b><br>
  Email: {{ env('SUPER_ADMIN_EMAIL', 'admin@sananbattery.local') }}<br>
  Password: password
</div>
@endunless
@endsection
