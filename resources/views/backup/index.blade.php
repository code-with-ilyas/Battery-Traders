@extends('layouts.app')
@section('title', 'Backup')
@section('content')
<div class="form-page">
  <div class="form-head">
    <div>
      <h2 class="form-title">Database Backup</h2>
      <p class="form-sub">Backup matlab poori database ki ek SQL file — data kharab ho jaye to isi file se wapas aa sakta hai. Rozana auto backup {{ $dailyTime }} par banta hai, aakhri {{ $keep }} backups rakhi jati hain.</p>
    </div>
    <div class="form-actions">
      <form method="POST" action="{{ route('backup.store') }}">
        @csrf
        <button type="submit" class="btn-primary btn-sm">Abhi Backup Banayen</button>
      </form>
    </div>
  </div>

  @if(session('success'))<p class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
  @if(session('error'))<p class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ session('error') }}</p>@endif

  <div class="form-card" style="margin-bottom:16px">
    <h3 style="font-weight:800;margin-bottom:6px">Backup Email (Gmail par bhejna)</h3>
    <p class="form-sub" style="margin-bottom:12px">Admin ki personal Gmail yahan likhen aur tick on karen — phir har backup us email par bhi jayega. Email tabhi jayegi jab server ki mail settings (.env mein MAIL_ wali lines, Gmail App Password ke saath) set hongi; warna backup sirf yahan save/download hoga. Password yahan kabhi na likhen.</p>
    @unless($mailConfigured)
      <p class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800" style="margin-bottom:12px">Mail settings abhi set nahi hain (MAIL_MAILER=log hai) — email abhi nahi jayegi, backup local hi banega.</p>
    @endunless
    <form method="POST" action="{{ route('backup.settings') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
      @csrf @method('PUT')
      <label style="flex:1;min-width:240px">Backup Email
        <input type="email" name="backup_email" value="{{ $backupEmail }}" placeholder="admin@gmail.com" class="form-input" style="width:100%">
      </label>
      <label style="display:inline-flex;gap:7px;align-items:center;font-weight:700;padding-bottom:10px">
        <input type="checkbox" name="backup_email_enabled" value="1" @checked($backupEmailEnabled)> Email par bhejen
      </label>
      <button type="submit" class="btn-primary btn-sm">Save</button>
    </form>
  </div>

  <div class="form-card">
    <h3 style="font-weight:800;margin-bottom:12px">Purani Backups</h3>
    @if(empty($backups))
      <p class="form-sub">Abhi koi backup nahi hai — upar wala button dabakar pehla backup banayen.</p>
    @else
      <div style="overflow-x:auto">
      <table style="width:100%;border-collapse:collapse;font-size:14px">
        <thead><tr style="text-align:left;border-bottom:2px solid #e2e8f0">
          <th style="padding:8px">S.No</th><th style="padding:8px">File</th><th style="padding:8px">Date / Time</th><th style="padding:8px">Size</th><th style="padding:8px;text-align:right">Actions</th>
        </tr></thead>
        <tbody>
        @foreach($backups as $i => $backup)
          <tr style="border-bottom:1px solid #eef2f7">
            <td style="padding:8px">{{ $i + 1 }}</td>
            <td style="padding:8px;font-weight:700">{{ $backup['name'] }}</td>
            <td style="padding:8px">{{ date('d-m-Y h:i A', $backup['modified']) }}</td>
            <td style="padding:8px">{{ number_format($backup['size'] / 1024, 1) }} KB</td>
            <td style="padding:8px;text-align:right;white-space:nowrap">
              <a href="{{ route('backup.download', $backup['name']) }}" class="btn-primary btn-sm" style="display:inline-block;text-decoration:none">Download</a>
              <form method="POST" action="{{ route('backup.destroy', $backup['name']) }}" style="display:inline" onsubmit="return confirm('Ye backup delete kar den?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-cancel-red">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      </div>
    @endif
    <p class="form-sub" style="margin-top:14px"><strong>Restore (backup wapas lagana):</strong> pehle current database ka bhi backup le len, phir download ki hui SQL file phpMyAdmin mein Import karen. Galat file import karne se live data ur sakta hai, is liye restore yahan ek click par nahi diya gaya.</p>
  </div>
</div>
@endsection
