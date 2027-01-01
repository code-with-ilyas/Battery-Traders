@extends('layouts.app')
@section('title', 'Backup')
@section('content')
<style>
  .bkp-page{max-width:1500px;margin:0 auto}
  .bkp-top{display:flex;justify-content:flex-end;align-items:center;gap:12px;margin-bottom:10px}
  .bkp-back{display:inline-flex;align-items:center;gap:6px;background:#0b2a4a;color:#fff;border-radius:10px;padding:8px 16px;font-size:13px;font-weight:800;text-decoration:none}
  .bkp-back:hover{background:#123a63;color:#fff}
  .bkp-layout{display:grid;grid-template-columns:340px 1fr;gap:18px;align-items:start}
  .bkp-left{position:sticky;top:16px;background:linear-gradient(160deg,#073763,#0b4a5e 60%,#065f46);border-radius:20px;padding:18px;color:#fff;box-shadow:0 14px 30px rgba(7,31,77,.18);overflow:hidden;max-height:calc(100dvh - 32px)}
  .bkp-left h3{font-size:22px;font-weight:900;margin:0 0 2px}
  .bkp-left .bkp-tag{color:#a7f3d0;font-size:13px;margin-bottom:12px}
  .bkp-big-btn{display:block;width:100%;background:linear-gradient(135deg,#10b981,#059669);border:0;border-radius:12px;padding:11px 14px;color:#fff;font-size:14px;font-weight:900;letter-spacing:.02em;cursor:pointer;text-align:center;box-shadow:0 8px 18px rgba(5,150,105,.35)}
  .bkp-big-btn:hover{background:#059669}
  .bkp-sec{margin-top:14px}
  .bkp-sec h4{font-size:16px;font-weight:900;margin:0 0 4px}
  .bkp-sec p{color:#dbeafe;font-size:14px;margin:0}
  .bkp-sec .bkp-on{color:#5eead4;font-weight:800}
  .bkp-gmail-input{width:100%;margin-top:8px;border-radius:10px;border:1px solid rgba(255,255,255,.35);background:rgba(255,255,255,.12);color:#fff;padding:9px 12px;font-size:14px;box-sizing:border-box}
  .bkp-gmail-input::placeholder{color:#bfdbfe}
  .bkp-check-row{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:12px}
  .bkp-check{display:flex;gap:8px;align-items:center;font-weight:700;font-size:14px;color:#fff;white-space:nowrap}
  .bkp-check input{width:18px;height:18px;accent-color:#10b981}
  .bkp-save-btn{background:#fff;color:#0b2a4a;border:0;border-radius:10px;padding:8px 20px;font-size:14px;font-weight:900;cursor:pointer;flex-shrink:0}
  .bkp-warn{background:rgba(254,243,199,.16);border:1px solid #fde68a;color:#fde68a;border-radius:10px;padding:9px 12px;font-size:13px;font-weight:700;margin-top:12px}
  .bkp-right{background:#fff;border:1px solid #e2e8f0;border-radius:20px;padding:22px;box-shadow:0 8px 22px rgba(7,31,77,.06);overflow-x:auto}
  .bkp-right h3{font-size:20px;font-weight:900;color:#0b2a4a;margin:0 0 14px}
  .bkp-table{width:100%;border-collapse:separate;border-spacing:0;min-width:640px}
  .bkp-table th{background:#0b2a4a;color:#fff;font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.04em;text-align:left;padding:10px 14px}
  .bkp-table th:first-child{border-radius:12px 0 0 0}.bkp-table th:last-child{border-radius:0 12px 0 0;text-align:right}
  .bkp-table td{padding:9px 14px;border-bottom:1px solid #e2e8f0;font-size:14px;color:#0b2a4a;vertical-align:middle}
  .bkp-table tbody tr:nth-child(even){background:#f8fafc}
  .bkp-sno{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:999px;background:#ecfdf5;color:#059669;font-weight:900;font-size:13px}
  .bkp-table td.bkp-act{text-align:right;white-space:nowrap}
  .bkp-row{display:flex;justify-content:space-between;align-items:center;gap:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:14px 18px;margin-bottom:14px}
  .bkp-row .bkp-when{font-weight:900;color:#0b2a4a;font-size:15px}
  .bkp-row .bkp-meta{font-size:13px;margin-top:2px}
  .bkp-meta .bkp-gmail-ok{color:#059669;font-weight:800}
  .bkp-meta .bkp-gmail-no{color:#b45309;font-weight:800}
  .bkp-actions{display:flex;gap:8px;align-items:center;flex-shrink:0}
  .bkp-dl{background:#0b2a4a;color:#fff;border-radius:9px;padding:9px 22px;font-size:14px;font-weight:800;text-decoration:none;white-space:nowrap}
  .bkp-dl:hover{background:#123a63;color:#fff}
  .bkp-del{background:#dc2626;color:#fff;border:0;border-radius:9px;padding:9px 14px;font-size:14px;font-weight:800;cursor:pointer}
  .bkp-empty{color:#64748b;font-size:14px}
  .bkp-alert{border-radius:12px;padding:12px 16px;font-size:14px;font-weight:700;margin-bottom:16px}
  .bkp-alert-ok{border:1px solid #a7f3d0;background:#ecfdf5;color:#065f46}
  .bkp-alert-err{border:1px solid #fecaca;background:#fef2f2;color:#991b1b}
  .bkp-restore{color:#92400e;font-size:13px;margin-top:16px}
  @media (max-width:900px){.bkp-layout{grid-template-columns:1fr}.bkp-left{position:static;max-height:none}.bkp-row{flex-direction:column;align-items:flex-start}}
</style>
<div class="bkp-page">
  <div class="bkp-top"><a href="{{ route('dashboard') }}" class="bkp-back">&larr; Dashboard</a></div>

  @if(session('success'))<p class="bkp-alert bkp-alert-ok">{{ session('success') }}</p>@endif
  @if(session('error'))<p class="bkp-alert bkp-alert-err">{{ session('error') }}</p>@endif

  <div class="bkp-layout">
    <div class="bkp-left">
      <h3>Backup</h3>
      <p class="bkp-tag">Data safe rakhen</p>

      <form method="POST" action="{{ route('backup.store') }}">
        @csrf
        <button type="submit" class="bkp-big-btn">Backup Banayen + Gmail Par Bhejen</button>
      </form>

      <div class="bkp-sec">
        <h4>Auto Backup</h4>
        <p>Roz raat {{ date('g:i A', strtotime($dailyTime)) }} khud banega — button dabane ki zaroorat nahi. <span class="bkp-on">ON &#10003;</span></p>
      </div>

      <div class="bkp-sec">
        <h4>Gmail</h4>
        <form method="POST" action="{{ route('backup.settings') }}">
          @csrf @method('PUT')
          <input type="email" name="backup_email" value="{{ $backupEmail }}" placeholder="admin@gmail.com" class="bkp-gmail-input">
          <div class="bkp-check-row">
            <label class="bkp-check">
              <input type="checkbox" name="backup_email_enabled" value="1" @checked($backupEmailEnabled)> Email bhejna ON
            </label>
            <button type="submit" class="bkp-save-btn">Save</button>
          </div>
        </form>
        @unless($mailConfigured)
          <p class="bkp-warn">Gmail bhejne ki setting abhi server par set nahi hai — backup abhi sirf system mein banega.</p>
        @endunless
      </div>

      <div class="bkp-sec">
        <h4>Aakhri {{ $keep }} backups</h4>
        <p>system mein rakhi jati hain</p>
      </div>
    </div>

    <div class="bkp-right">
      <h3>Purani Backups</h3>
      @if($backups->isEmpty())
        <p class="bkp-empty">Abhi koi backup nahi hai — left wala button dabakar pehla backup banayen.</p>
      @else
        <table class="bkp-table">
          <thead>
            <tr><th>S.No</th><th>Date / Time</th><th>Size</th><th>Gmail Status</th><th>Action</th></tr>
          </thead>
          <tbody>
            @foreach($backups as $backup)
              <tr>
                <td><span class="bkp-sno">{{ ($backups->currentPage() - 1) * $backups->perPage() + $loop->iteration }}</span></td>
                <td><strong>{{ date('d-m-Y', $backup['modified']) }}</strong> &nbsp; {{ date('g:i A', $backup['modified']) }}</td>
                <td>{{ $backup['size'] >= 1048576 ? number_format($backup['size'] / 1048576, 1).' MB' : number_format($backup['size'] / 1024, 1).' KB' }}</td>
                <td>
                  @if(in_array($backup['name'], $emailedFiles ?? [], true))
                    <span class="bkp-meta"><span class="bkp-gmail-ok">Gmail par gaya</span></span>
                  @else
                    <span class="bkp-meta"><span class="bkp-gmail-no">Sirf system mein</span></span>
                  @endif
                </td>
                <td class="bkp-act">
                  <span class="bkp-actions" style="display:inline-flex">
                    <a href="{{ route('backup.download', $backup['name']) }}" class="bkp-dl">Download</a>
                    <form method="POST" action="{{ route('backup.destroy', $backup['name']) }}" onsubmit="return confirm('Ye backup delete kar den?')" style="display:inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="bkp-del">Delete</button>
                    </form>
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div style="padding-top:12px">{{ $backups->links() }}</div>
      @endif
      <p class="bkp-restore"><strong>Restore:</strong> pehle current data ka backup le len, phir SQL file phpMyAdmin mein Import karen.</p>
    </div>
  </div>
</div>
@endsection
