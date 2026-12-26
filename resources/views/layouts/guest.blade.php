<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Login') — Sanan Battery Traders</title>
<link rel="icon" href="{{ asset('images/favicon.svg').'?v=design10' }}" type="image/svg+xml">
<style>
*{box-sizing:border-box}body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:#071f4d;color:#0f172a}
.wrap{min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:1rem}
.card{position:relative;width:100%;max-width:72rem;display:grid;overflow:hidden;border-radius:1.5rem;background:#fff;box-shadow:0 25px 50px -12px rgba(0,0,0,.5)}
@media(min-width:1024px){.card{grid-template-columns:1fr 1fr}}
.left{display:none;flex-direction:column;align-items:center;justify-content:center;gap:1rem;background:linear-gradient(135deg,#fff,#ecfdf5);padding:2.5rem}
@media(min-width:1024px){.left{display:flex}}
.left .logo{width:100%;max-width:20rem;object-fit:contain}
.left .battery{width:100%;max-width:26rem;height:15rem;object-fit:contain;border-radius:1rem;background:#fff}
.left p{margin:0;text-align:center;font-size:.875rem;font-weight:600;color:#475569;white-space:nowrap}
.right{padding:1.5rem}
@media(min-width:640px){.right{padding:2.5rem}}
.mobile-logo{display:block;margin:0 auto 1rem;height:6rem;object-fit:contain}
@media(min-width:1024px){.mobile-logo{display:none}}
.home-icon{position:absolute;top:1rem;right:1rem;z-index:5;display:flex;align-items:center;justify-content:center;width:2.75rem;height:2.75rem;border-radius:9999px;background:#f59e0b;color:#071f4d;text-decoration:none;box-shadow:0 4px 14px rgba(0,0,0,.18)}
.home-icon:hover{background:#fbbf24}
.home-icon svg{width:1.35rem;height:1.35rem}
h1{margin:0;font-size:1.5rem;font-weight:800;color:#071f4d}
.sub{margin:.25rem 0 0;font-size:.875rem;color:#64748b}
.status{margin-top:1rem;border-radius:.75rem;background:#ecfdf5;padding:.75rem 1rem;font-size:.875rem;color:#065f46}
form{margin-top:1.5rem;display:grid;gap:1rem}
.label{display:block;font-size:.875rem;font-weight:600;color:#334155;margin-bottom:.35rem}
.input{width:100%;border:1px solid #cbd5e1;border-radius:.75rem;padding:.7rem .9rem;font-size:.95rem;outline:none}
.input:focus{border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.18)}
.err{margin:.35rem 0 0;font-size:.875rem;color:#dc2626}
.row{display:flex;align-items:center;justify-content:space-between;font-size:.875rem}
.row label{display:flex;align-items:center;gap:.5rem}
.row a{font-weight:600;color:#047857;text-decoration:none}
.row a:hover{text-decoration:underline}
.btn{width:100%;border:0;border-radius:.75rem;background:#059669;color:#fff;padding:.85rem;font-size:1rem;font-weight:700;cursor:pointer}
.btn:hover{background:#047857}
.detail{margin-top:1rem;border:1px dashed #a7f3d0;border-radius:.75rem;background:#f0fdf4;padding:.75rem 1rem;font-size:.85rem;color:#334155;line-height:1.6}
.detail b{color:#071f4d}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <a href="{{ route('home') }}" class="home-icon" title="Homepage" aria-label="Homepage">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg>
    </a>
    <div class="left">
      <img src="{{ asset('images/logo.svg').'?v=design10' }}" alt="Sanan Battery Traders" class="logo">
      <img src="{{ \App\Support\BatteryPhotos::PHOTOS['car'] }}" alt="Osaka car battery — Sanan Battery Traders" class="battery">
      <p>Battery Sales • Old Battery Exchange • Warranty</p>
    </div>
    <div class="right">
      <img src="{{ asset('images/logo.svg').'?v=design10' }}" alt="Sanan Battery Traders" class="mobile-logo">
      @yield('content')
    </div>
  </div>
</div>
</body></html>
