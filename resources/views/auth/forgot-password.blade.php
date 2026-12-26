@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<h1 >Forgot Password</h1>
<p class="sub">Email likhen, reset link bhej diya jayega.</p>
@if(session('status'))<div class="status">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf
  <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="input">
  @error('email')<p class="err">{{ $message }}</p>@enderror</div>
  <button class="btn">Send Reset Link</button>
  <a href="{{ route('login') }}" style="display:block;text-align:center;font-size:.875rem;font-weight:600;color:#64748b;text-decoration:none">← Back to Login</a>
</form>
@endsection
