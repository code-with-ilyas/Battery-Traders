@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<style>
  .pf-head{background:linear-gradient(120deg,#041a33,#0a2c52 55%,#06332e);border-radius:16px;padding:12px 18px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;box-shadow:0 14px 34px rgba(7,31,77,.22)}
  .pf-photo-wrap{position:relative;flex:0 0 auto}
  .pf-photo{width:72px;height:72px;border-radius:9999px;object-fit:cover;background:#059669;color:#fff;font-weight:800;font-size:34px;display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 3px rgba(52,211,153,.65),0 10px 24px rgba(0,0,0,.35)}
  .pf-cam{position:absolute;right:2px;bottom:2px;width:32px;height:32px;border-radius:9999px;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.35);border:2px solid #041a33}
  .pf-cam svg{width:16px;height:16px}
  .pf-name{color:#fff;font-weight:800;font-size:20px;line-height:1.2}
  .pf-meta{color:#a7c4e2;font-size:13.5px;margin-top:4px}
  .pf-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(16,185,129,.16);color:#34d399;border:1px solid rgba(52,211,153,.45);border-radius:9999px;padding:3px 11px;font-size:12px;font-weight:700;margin-top:8px}
</style>
<div class="form-page">
  <div class="form-head"><div><h2 class="form-title">My Profile</h2><p class="form-sub">Apni maloomat aur photo — sab ek hi screen par, scroll nahi</p></div><div class="form-actions"><a href="{{ route('dashboard') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="profileForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Changes</button></div></div>
  <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
    @csrf @method('PUT')
    <div class="pf-head">
      <div class="pf-photo-wrap">
        @if($user->avatarUrl())
          <img id="avatarPreview" src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="pf-photo">
        @else
          <span id="avatarPreview" class="pf-photo">{{ $user->initials() }}</span>
        @endif
        <label for="avatar" class="pf-cam" title="Photo change karen">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3.5"/></svg>
        </label>
        <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="hidden">
      </div>
      <div class="min-w-0">
        <p class="pf-name">{{ $user->name }}</p>
        <p class="pf-meta">{{ $user->email }}@if($user->phone) • {{ $user->phone }}@endif</p>
        <span class="pf-badge"><span>●</span> {{ $user->getRoleNames()->join(', ') }} • Online</span>
        <p class="pf-meta" style="font-size:12px">Camera icon click karke apni tasveer lagayen (PNG/JPG, max 5 MB), phir Save Changes dabayen.</p>
        @if($user->avatar)
          <label class="pf-meta" style="display:inline-flex;gap:6px;align-items:center;cursor:pointer"><input type="checkbox" name="remove_avatar" value="1"> Photo remove karen</label>
        @endif
      </div>
    </div>
    <div class="mt-3 grid gap-3 lg:grid-cols-2">
      <div class="card p-4">
        <h2 class="font-bold text-[#071f4d]">Personal Information</h2>
        <div class="mt-3 space-y-3">
          <div><label class="label" for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
          <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input"></div>
          <div><label class="label" for="phone">Phone / WhatsApp</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="0300-0000000"></div>
        </div>
      </div>
  </form>
      <div class="card p-4" style="border-color:#a7f3d0">
        <h2 class="font-bold text-[#071f4d]">Change Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="mt-3 space-y-3">@csrf @method('PUT')
          <div><label class="label" for="current_password">Current Password</label><input id="current_password" name="current_password" type="password" required class="input"></div>
          <div><label class="label" for="password">New Password</label><input id="password" name="password" type="password" required class="input"></div>
          <div><label class="label" for="password_confirmation">Confirm Password</label><input id="password_confirmation" name="password_confirmation" type="password" required class="input"></div>
          <button class="btn-navy btn-sm">Change Password</button>
        </form>
      </div>
    </div>
</div>
<script>
document.getElementById('avatar').addEventListener('change', function (e) {
  var file = e.target.files[0]; if (!file) return;
  var url = URL.createObjectURL(file), el = document.getElementById('avatarPreview');
  if (el.tagName === 'IMG') { el.src = url; }
  else { var img = document.createElement('img'); img.id = 'avatarPreview'; img.className = 'pf-photo'; img.src = url; el.replaceWith(img); }
});
</script>
@endsection
