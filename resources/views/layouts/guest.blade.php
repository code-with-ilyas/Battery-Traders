<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Login') — {{ \App\Models\Setting::softwareName() }}</title>
<link rel="icon" href="{{ \App\Models\Setting::faviconUrl() }}" type="{{ \App\Models\Setting::faviconType() }}">
<style>
*{box-sizing:border-box}
html,body{height:100dvh;overflow:hidden}
body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:radial-gradient(60rem 40rem at 15% 0%,#0b3b8f 0%,#071f4d 55%,#04163a 100%);color:#0f172a}
.wrap{height:100dvh;display:flex;align-items:center;justify-content:center;padding:.75rem}
.card{position:relative;width:100%;max-width:64rem;max-height:calc(100dvh - 1.5rem);display:grid;overflow:hidden;border-radius:1.5rem;background:#fff;box-shadow:0 25px 50px -12px rgba(0,0,0,.55)}
@media(min-width:1024px){.card{grid-template-columns:1fr 1fr}}
.left{display:none;flex-direction:column;align-items:center;justify-content:center;gap:.85rem;background:linear-gradient(160deg,#ffffff,#ecfdf5);padding:1.75rem 2rem;border-right:1px solid #e2e8f0}
@media(min-width:1024px){.left{display:flex}}
.left .logo{width:100%;max-width:14.5rem;object-fit:contain}
.left .battery{width:100%;max-width:22rem;height:10.5rem;object-fit:contain;border-radius:1rem;background:#fff}
.left p{margin:0;text-align:center;font-size:.85rem;font-weight:700;color:#475569;white-space:nowrap}
.left .addr{font-size:.78rem;font-weight:600;color:#94a3b8;white-space:normal;max-width:22rem;line-height:1.5}
.right{padding:1.5rem 1.5rem 1.25rem;overflow-y:auto;scrollbar-width:none}
.right::-webkit-scrollbar{display:none}
@media(min-width:640px){.right{padding:2rem 2.5rem 1.5rem}}
.mobile-logo{display:block;margin:0 auto .75rem;height:4.75rem;object-fit:contain}
@media(min-width:1024px){.mobile-logo{display:none}}
.home-icon{position:absolute;top:.9rem;right:.9rem;z-index:5;display:flex;align-items:center;justify-content:center;width:2.6rem;height:2.6rem;border-radius:9999px;background:#f59e0b;color:#071f4d;text-decoration:none;box-shadow:0 4px 14px rgba(0,0,0,.18)}
.home-icon:hover{background:#fbbf24}
.home-icon svg{width:1.3rem;height:1.3rem}
h1{margin:0;font-size:1.45rem;font-weight:800;color:#071f4d}
.sub{margin:.25rem 0 0;font-size:.875rem;color:#64748b}
.status{margin-top:.9rem;border-radius:.75rem;background:#ecfdf5;padding:.65rem .9rem;font-size:.875rem;color:#065f46}
form{margin-top:1.15rem;display:grid;gap:.85rem}
.label{display:block;font-size:.875rem;font-weight:600;color:#334155;margin-bottom:.3rem}
.input{width:100%;border:1px solid #cbd5e1;border-radius:.75rem;padding:.62rem .9rem;font-size:.95rem;outline:none;background:#fff}
.input:focus{border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.18)}
.pw-wrap{position:relative}
.pw-wrap .input{padding-right:2.9rem}
.pw-toggle{position:absolute;top:50%;right:.45rem;transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:2.2rem;height:2.2rem;border:0;border-radius:.6rem;background:transparent;color:#64748b;cursor:pointer}
.pw-toggle:hover{color:#047857;background:#ecfdf5}
.pw-toggle svg{width:1.2rem;height:1.2rem}
.err{margin:.3rem 0 0;font-size:.85rem;color:#dc2626}
.row{display:flex;align-items:center;justify-content:space-between;font-size:.875rem}
.row label{display:flex;align-items:center;gap:.5rem}
.row a{font-weight:600;color:#047857;text-decoration:none}
.row a:hover{text-decoration:underline}
.btn{width:100%;border:0;border-radius:.75rem;background:#059669;color:#fff;padding:.78rem;font-size:1rem;font-weight:700;cursor:pointer}
.btn:hover{background:#047857}
.foot{margin:1rem 0 0;text-align:center;font-size:.78rem;color:#94a3b8}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <a href="{{ route('home') }}" class="home-icon" title="Homepage" aria-label="Homepage">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg>
    </a>
    <div class="left">
      <img src="{{ \App\Models\Setting::fullLogoUrl() }}" alt="{{ \App\Models\Setting::softwareName() }}" class="logo">
      <img src="{{ \App\Support\BatteryPhotos::PHOTOS['car'] }}" alt="Pronix car battery — {{ \App\Models\Setting::softwareName() }}" class="battery">
      <p style="font-size:1.15rem;font-weight:800;letter-spacing:.04em;color:#071f4d">Pronix</p>
      <p>Battery Sales • Old Battery Exchange • Warranty</p>
      <p class="addr">{{ \App\Models\Setting::get('company_address', 'Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar') }}</p>
    </div>
    <div class="right">
      <img src="{{ \App\Models\Setting::fullLogoUrl() }}" alt="{{ \App\Models\Setting::softwareName() }}" class="mobile-logo">
      @yield('content')
      <p class="foot">{{ \App\Models\Setting::softwareName() }} — {{ \App\Models\Setting::softwareSubtitle() }}</p>
    </div>
  </div>
</div>
@yield('scripts')
</body></html>
