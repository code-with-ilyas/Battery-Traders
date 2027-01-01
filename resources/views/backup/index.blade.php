@extends('layouts.app')
@section('title', 'Backup')
@section('content')
<style>
  .bkp-page{max-width:1180px;margin:0 auto}
  .bkp-title{font-size:30px;font-weight:900;color:#0b2a4a;line-height:1.15}
  .bkp-sub{color:#64748b;font-size:14px;margin:4px 0 18px}
  .bkp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px}
  .bkp-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 8px 22px rgba(7,31,77,.06);margin-bottom:16px}
  .bkp-grid .bkp-card{margin-bottom:0}
  .bkp-card-head{background:#0b2a4a;color:#fff;font-weight:800;font-size:15px;padding:12px 18px}
  .bkp-card-body{padding:16px 18px}
  .bkp-note{color:#64748b;font-size:13px;margin-bottom:14px}
  .bkp-btn{display:inline-flex;align-items:center;justify-content:center;border-radius:10px;padding:10px 26px;font-size:14px;font-weight:800;text-decoration:none;border:1px solid transparent;cursor:pointer;white-space:nowrap}
  .bkp-btn-emerald{background:#059669;border-color:#059669;color:#fff}
  .bkp-btn-emerald:hover{background:#047857;color:#fff}
  .bkp-btn-navy{background:#0b2a4a;border-color:#0b2a4a;color:#fff;min-width:190px}
  .bkp-btn-navy:hover{background:#123a63;color:#fff}
  .bkp-btn-sm{padding:7px 16px;font-size:13px;border-radius:9px}
  .bkp-btn-red{background:#dc2626;border-color:#dc2626;color:#fff}
  .bkp-btn-red:hover{background:#b91c1c;color:#fff}
  .bkp-email-row{display:flex;gap:14px;align-items:end;flex-wrap:wrap}
  .bkp-email-row label{flex:1;min-width:240px;font-weight:800;color:#0b2a4a;font-size:14px}
  .bkp-email-row .form-input{width:100%;margin-top:8px;border-radius:10px;padding:11px 14px}
  .bkp-check{display:inline-flex;gap:8px;align-items:center;font-weight:700;font-size:14px;color:#0b2a4a;margin-top:14px}
  .bkp-check input{width:18px;height:18px;accent-color:#059669}
  .bkp-table{width:100%;border-collapse:collapse;font-size:14px}
  .bkp-table thead th{background:#0b2a4a;color:#fff;text-align:left;padding:11px 14px;font-weight:800;white-space:nowrap}
  .bkp-table thead th:first-child{border-radius:10px 0 0 10px}
  .bkp-table thead th:last-child{border-radius:0 10px 10px 0;text-align:right}
  .bkp-table tbody td{padding:11px 14px;border-bottom:1px solid #eef2f7;color:#334155}
  .bkp-table tbody tr:nth-child(even){background:#f4f8fc}
  .bkp-table tbody td:last-child{text-align:right;white-space:nowrap}
  .bkp-restore{background:#fffbeb;border:1px solid #fde68a;border-radius:14px;padding:16px 18px;color:#92400e;font-size:14px}
  .bkp-restore strong{display:block;margin-bottom:4px}
  .bkp-alert{border-radius:12px;padding:12px 16px;font-size:14px;font-weight:700;margin-bottom:16px}
  .bkp-alert-ok{border:1px solid #a7f3d0;background:#ecfdf5;color:#065f46}
  .bkp-alert-err{border:1px solid #fecaca;background:#fef2f2;color:#991b1b}
  .bkp-alert-warn{border:1px solid #fde68a;background:#fffbeb;color:#92400e}
  @media (max-width:900px){.bkp-grid{grid-template-columns:1fr}.bkp-btn-navy{min-width:0}}
</style>
<div class="bkp-page">
  <h2 class="bkp-title">Backup</h2>
  <p class="bkp-sub">Database backup — one click, daily auto, Gmail par bhi</p>

  @if(session('success'))<p class="bkp-alert bkp-alert-ok">{{ session('success') }}</p>@endif
  @if(session('error'))<p class="bkp-alert bkp-alert-err">{{ session('error') }}</p>@endif

  <div class="bkp-grid">
    <div class="bkp-card">
      <div class="bkp-card-head">Abhi Backup Banayen</div>
      <div class="bkp-card-body">
        <p class="bkp-note">Poori database ki SQL file banegi — data kharab ho jaye to isi file se wapas aa sakta hai.</p>
        <form method="POST" action="{{ route('backup.store') }}">
          @csrf
          <button type="submit" class="bkp-btn bkp-btn-emerald">Backup Banayen</button>
        </form>
      </div>
    </div>

    <div class="bkp-card">
      <div class="bkp-card-head">Daily Auto Backup</div>
      <div class="bkp-card-body">
        <p class="bkp-note">Raat {{ $dailyTime }} &bull; Aakhri {{ $keep }} backups rakhi jati hain</p>
        <span class="bkp-btn bkp-btn-navy">ON</span>
      </div>
    </div>

    <div class="bkp-card">
      <div class="bkp-card-head">Last Backup</div>
      <div class="bkp-card-body">
        @if(!empty($lastBackup))
          <p class="bkp-note">{{ date('d-m-Y', $lastBackup['modified']) }} &bull; {{ date('g:i A', $lastBackup['modified']) }} &bull; {{ $lastBackup['size'] >= 1048576 ? number_format($lastBackup['size'] / 1048576, 1).' MB' : number_format($lastBackup['size'] / 1024, 1).' KB' }}</p>
          <a href="{{ route('backup.download', $lastBackup['name']) }}" class="bkp-btn bkp-btn-navy">Download</a>
        @else
          <p class="bkp-note">Abhi koi backup nahi hai — pehla backup banayen.</p>
        @endif
      </div>
    </div>
  </div>

  <div class="bkp-card">
    <div class="bkp-card-head">Backup Email Settings</div>
    <div class="bkp-card-body">
      <p class="bkp-note">Admin ki personal Gmail yahan likhen aur tick on karen — phir har backup us email par bhi jayega. Email tabhi jayegi jab server ki mail settings (.env mein MAIL_ wali lines, Gmail App Password ke saath) set hongi; warna backup sirf yahan save/download hoga. Password yahan kabhi na likhen.</p>
      @unless($mailConfigured)
        <p class="bkp-alert bkp-alert-warn">Mail settings abhi set nahi hain (MAIL_MAILER=log hai) — email abhi nahi jayegi, backup local hi banega.</p>
      @endunless
      <form method="POST" action="{{ route('backup.settings') }}">
        @csrf @method('PUT')
        <div class="bkp-email-row">
          <label>Backup Email (admin ki Gmail)
            <input type="email" name="backup_email" value="{{ $backupEmail }}" placeholder="admin@gmail.com" class="form-input">
          </label>
          <button type="submit" class="bkp-btn bkp-btn-navy">Save Settings</button>
        </div>
        <label class="bkp-check">
          <input type="checkbox" name="backup_email_enabled" value="1" @checked($backupEmailEnabled)> Email par bhejen — daily backup Gmail par jayega
        </label>
      </form>
    </div>
  </div>

  <div class="bkp-card">
    <div class="bkp-card-head">Purani Backups</div>
    <div class="bkp-card-body">
      @if($backups->isEmpty())
        <p class="bkp-note" style="margin-bottom:0">Abhi koi backup nahi hai — upar wala button dabakar pehla backup banayen.</p>
      @else
        <div style="overflow-x:auto">
        <table class="bkp-table">
          <thead><tr>
            <th>S.No</th><th>Backup File</th><th>Date / Time</th><th>Size</th><th>Action</th>
          </tr></thead>
          <tbody>
          @foreach($backups as $backup)
            <tr>
              <td>{{ $backups->firstItem() + $loop->index }}</td>
              <td style="font-weight:700;color:#0b2a4a">{{ $backup['name'] }}</td>
              <td>{{ date('d-m-Y', $backup['modified']) }} &nbsp; {{ date('g:i A', $backup['modified']) }}</td>
              <td style="font-weight:800;color:#0b2a4a">{{ $backup['size'] >= 1048576 ? number_format($backup['size'] / 1048576, 1).' MB' : number_format($backup['size'] / 1024, 1).' KB' }}</td>
              <td>
                <a href="{{ route('backup.download', $backup['name']) }}" class="bkp-btn bkp-btn-emerald bkp-btn-sm">Download</a>
                <form method="POST" action="{{ route('backup.destroy', $backup['name']) }}" style="display:inline" onsubmit="return confirm('Ye backup delete kar den?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="bkp-btn bkp-btn-red bkp-btn-sm">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
        </div>
        <div style="padding-top:12px">{{ $backups->links() }}</div>
      @endif
    </div>
  </div>

  <div class="bkp-restore">
    <strong>Restore hidayat:</strong>
    Pehle current database ka bhi backup le len, phir download ki hui SQL file phpMyAdmin mein Import karen. Galat file import karne se live data ur sakta hai, is liye restore yahan ek click par nahi diya gaya.
  </div>
</div>
@endsection
