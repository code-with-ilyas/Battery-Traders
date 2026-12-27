@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<h1>Welcome Back</h1>
<p class="sub">{{ \App\Models\Setting::softwareName() }} — staff login</p>
@if(session('status'))<div class="status">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}">
  @csrf
  <div><label class="label" for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input">
    @error('email')<p class="err">{{ $message }}</p>@enderror</div>
  <div><label class="label" for="password">Password</label>
    <div class="pw-wrap">
      <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
      <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password" title="Show password">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
      </button>
    </div>
    @error('password')<p class="err">{{ $message }}</p>@enderror</div>
  <div class="row">
    <label><input type="checkbox" name="remember"> Remember me</label>
    <a href="{{ route('password.request') }}">Forgot password?</a>
  </div>
  <button class="btn">Login</button>
</form>
@endsection
@section('scripts')
<script>
document.getElementById('pwToggle').addEventListener('click', function () {
  var pw = document.getElementById('password');
  var show = pw.type === 'password';
  pw.type = show ? 'text' : 'password';
  this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  this.title = show ? 'Hide password' : 'Show password';
  pw.focus();
});
</script>
@endsection
