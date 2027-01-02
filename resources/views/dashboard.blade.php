@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<style>
  /* Professional Dashboard — saaf heading, paisay walay cards pehle, phir stock/warranty groups */
  .dash-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:linear-gradient(120deg,#071f4d 0%,#0a3a5c 55%,#065f46 130%);border-radius:20px;padding:22px 26px;color:#fff;box-shadow:0 14px 34px rgba(7,31,77,.22)}
  .dash-date{font-size:12.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#6ee7b7}
  .dash-welcome{margin-top:4px;font-size:26px;font-weight:900;line-height:1.15}
  .dash-sub{margin-top:6px;font-size:13.5px;color:#bfdbfe}
  .dash-actions{display:flex;flex-wrap:wrap;gap:10px}
  .dash-action{display:inline-flex;align-items:center;gap:8px;border-radius:12px;padding:11px 18px;font-size:14px;font-weight:800;text-decoration:none;transition:all .15s;white-space:nowrap}
  .dash-action svg{width:17px;height:17px}
  .dash-action-primary{background:#059669;color:#fff;box-shadow:0 8px 20px rgba(16,185,129,.4)}
  .dash-action-primary:hover{background:#10b981;color:#fff}
  .dash-action-ghost{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.35)}
  .dash-action-ghost:hover{background:rgba(255,255,255,.22);color:#fff}
  .dash-section{margin-top:26px}
  .dash-section-title{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:900;letter-spacing:.1em;text-transform:uppercase;color:#071f4d}
  .dash-section-title::before{content:'';width:5px;height:18px;border-radius:99px;background:#059669}
  .dash-grid{display:grid;gap:16px;margin-top:14px;grid-template-columns:repeat(2,minmax(0,1fr))}
  .dash-card{position:relative;background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:18px;box-shadow:0 4px 16px rgba(7,31,77,.06);overflow:hidden;transition:transform .15s,box-shadow .15s}
  .dash-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(7,31,77,.12)}
  .dash-card::before{content:'';position:absolute;inset:0 0 auto 0;height:4px;background:var(--dash-tone,#059669)}
  .dash-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
  .dash-label{font-size:13px;font-weight:800;color:#64748b;line-height:1.3}
  .dash-icon{display:flex;align-items:center;justify-content:center;width:42px;height:42px;flex:0 0 42px;border-radius:13px;background:var(--dash-soft,#ecfdf5);color:var(--dash-tone,#059669)}
  .dash-icon svg{width:21px;height:21px}
  .dash-value{margin-top:10px;font-size:clamp(20px,2vw,27px);font-weight:900;line-height:1.15;color:#071f4d;word-break:break-word}
  .dash-card.dash-alert .dash-value{color:#dc2626}
  .dash-note{margin-top:5px;font-size:12.5px;font-weight:600;color:#94a3b8}
  .dash-bottom{display:grid;gap:16px;margin-top:26px;grid-template-columns:1fr}
  .dash-panel{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:20px 22px;box-shadow:0 4px 16px rgba(7,31,77,.06)}
  .dash-panel h3{font-size:16px;font-weight:900;color:#071f4d}
  .dash-low-list{margin-top:10px}
  .dash-low-list li{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;padding:9px 0;border-bottom:1px solid #f1f5f9;font-size:14px;color:#334155}
  .dash-low-list li:last-child{border-bottom:0}
  .dash-low-stock{font-weight:900;color:#dc2626;background:#fef2f2;border:1px solid #fecaca;border-radius:99px;padding:3px 12px;font-size:12.5px;white-space:nowrap}
  .dash-role-text{margin-top:8px;font-size:14px;line-height:1.6;color:#475569}
  .dash-role-links{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
  @media (min-width:900px){
    .dash-grid-money{grid-template-columns:repeat(3,minmax(0,1fr))}
    .dash-grid-stock{grid-template-columns:repeat(4,minmax(0,1fr))}
    .dash-grid-service{grid-template-columns:repeat(3,minmax(0,1fr))}
  }
  @media (min-width:1280px){
    .dash-grid-money{grid-template-columns:repeat(5,minmax(0,1fr))}
    .dash-grid-service{grid-template-columns:repeat(5,minmax(0,1fr))}
    .dash-bottom-has-low{grid-template-columns:2fr 1fr}
  }
  @media (max-width:640px){
    .dash-head{padding:18px}
    .dash-welcome{font-size:21px}
    .dash-grid{grid-template-columns:1fr 1fr;gap:12px}
    .dash-card{padding:14px}
    .dash-icon{width:36px;height:36px;flex-basis:36px}
    .dash-action{padding:10px 14px;font-size:13px}
  }

  .dash-hero{margin-top:18px;background:linear-gradient(120deg,#063a75 0%,#0b4f6c 45%,#0e6b63 75%,#07805c 100%);border-radius:20px;padding:22px 26px;color:#fff;box-shadow:0 14px 34px rgba(6,58,117,.25)}
  .dash-hero h3{font-size:21px;font-weight:900}
  .dash-hero-grid{display:grid;gap:16px;margin-top:16px;grid-template-columns:repeat(2,minmax(0,1fr))}
  .dash-hero-label{font-size:13px;font-weight:700;color:#a7f3d0}
  .dash-hero-value{margin-top:4px;font-size:clamp(18px,2vw,25px);font-weight:900;word-break:break-word}
  .dash-charts{display:grid;gap:16px;margin-top:18px;grid-template-columns:1fr}
  .dash-chart-card{background:#fff;border:1px solid #dbe7ee;border-radius:20px;padding:20px 22px;box-shadow:0 4px 16px rgba(6,58,117,.06)}
  .dash-chart-card h3{font-size:17px;font-weight:900;color:#0a2e4f}
  .dash-donut-wrap{display:flex;flex-wrap:wrap;align-items:center;gap:20px;margin-top:14px}
  .dash-legend{font-size:14px;color:#334155}
  .dash-legend li{display:flex;align-items:center;gap:8px;padding:4px 0}
  .dash-dot{width:12px;height:12px;border-radius:99px;flex:0 0 12px}
  .dash-strip{margin-top:18px;background:#fff;border:1px solid #dbe7ee;border-radius:20px;padding:18px 22px;box-shadow:0 4px 16px rgba(6,58,117,.06)}
  .dash-strip h3{font-size:16px;font-weight:900;color:#0a2e4f}
  .dash-strip-line{margin-top:8px;font-size:14px;color:#475569;display:flex;flex-wrap:wrap;gap:8px 18px}
  @media (min-width:900px){.dash-hero-grid{grid-template-columns:repeat(5,minmax(0,1fr))}.dash-charts{grid-template-columns:1.8fr 1fr}}
</style>

<div class="dash-head">
  <div>
    <p class="dash-date">{{ now()->format('l, d-m-Y') }}</p>
    <h2 class="dash-welcome">Welcome, {{ auth()->user()->name }}</h2>
    <p class="dash-sub">{{ $company }} — aaj ka hisaab ek nazar mein.</p>
  </div>
  <div class="dash-actions">
    @can('sales.create')<a href="{{ route('sales.create') }}" class="dash-action dash-action-primary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M3 3h2l2.4 12.4a1 1 0 0 0 1 .6h8.9a1 1 0 0 0 1-.8L20 7H6"/></svg> POS Sale</a>@endcan
    @can('purchases.create')<a href="{{ route('purchases.create') }}" class="dash-action dash-action-ghost"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> New Purchase</a>@endcan
    @can('accounting.view')<a href="{{ route('cash-book.index') }}" class="dash-action dash-action-ghost"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4a1 1 0 0 0-1-1H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/></svg> Cash Book</a>@endcan
  </div>
</div>

{{-- Design B: Hero Aaj Ka Hisaab + charts + cards, sab real data --}}
<div class="dash-hero">
  <h3>Aaj Ka Hisaab</h3>
  <div class="dash-hero-grid">
    <div><p class="dash-hero-label">Sale</p><p class="dash-hero-value">Rs {{ number_format($todaySales) }}</p></div>
    <div><p class="dash-hero-label">Cash Mila</p><p class="dash-hero-value">Rs {{ number_format($todayCashMila) }}</p></div>
    <div><p class="dash-hero-label">Baqaya Bana</p><p class="dash-hero-value">Rs {{ number_format($todayBaqayaBana) }}</p></div>
    <div><p class="dash-hero-label">Kharcha</p><p class="dash-hero-value">Rs {{ number_format($todayExpense) }}</p></div>
    <div><p class="dash-hero-label">Cash in Hand</p><p class="dash-hero-value">Rs {{ number_format($todayNetCash) }}</p></div>
  </div>
</div>

@php
  $trendMax = max(1, $cashTrend->max('value'));
  $trendMin = min(0, $cashTrend->min('value'));
  $trendRange = max(1, $trendMax - $trendMin);
  $points = $cashTrend->values()->map(fn ($d, $i) => round(30 + $i * 90, 1).','.round(150 - (($d['value'] - $trendMin) / $trendRange) * 120, 1))->implode(' ');
  $donutColors = ['#07805c', '#063a75', '#f59e0b', '#38b2c4', '#7c3aed', '#dc2626'];
  $donutTotal = max(1, $stockByType->sum());
  $donutOffset = 0;
  $donutSegments = [];
  foreach ($stockByType as $name => $qty) {
      $pct = $qty / $donutTotal * 100;
      $donutSegments[] = ['name' => $name, 'qty' => $qty, 'pct' => $pct, 'offset' => $donutOffset];
      $donutOffset += $pct;
  }
@endphp
<div class="dash-charts">
  <div class="dash-chart-card">
    <h3>Cash in Hand — 7 Days</h3>
    <svg viewBox="0 0 600 190" style="width:100%;height:auto;margin-top:12px" role="img" aria-label="Cash in Hand 7 days chart">
      <polyline points="{{ $points }}" fill="none" stroke="#07805c" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      @foreach($cashTrend->values() as $i => $d)
        @php $cx = 30 + $i * 90; $cy = 150 - (($d['value'] - $trendMin) / $trendRange) * 120; @endphp
        <circle cx="{{ $cx }}" cy="{{ round($cy,1) }}" r="6" fill="#fff" stroke="#07805c" stroke-width="4"/>
        <text x="{{ $cx }}" y="182" text-anchor="middle" font-size="13" fill="#64748b">{{ $d['label'] }}</text>
      @endforeach
    </svg>
  </div>
  <div class="dash-chart-card">
    <h3>Stock by Type</h3>
    <div class="dash-donut-wrap">
      <svg viewBox="0 0 120 120" style="width:150px;height:150px;flex:0 0 150px" role="img" aria-label="Stock by type chart">
        @foreach($donutSegments as $i => $seg)
          <circle cx="60" cy="60" r="45" fill="none" stroke="{{ $donutColors[$i % count($donutColors)] }}" stroke-width="22"
            stroke-dasharray="{{ round($seg['pct'] * 2.827, 1) }} 282.7" stroke-dashoffset="{{ round(70.7 - $seg['offset'] * 2.827, 1) }}"/>
        @endforeach
        <text x="60" y="60" text-anchor="middle" font-size="19" font-weight="900" fill="#0a2e4f">{{ number_format($totalStock) }}</text>
        <text x="60" y="76" text-anchor="middle" font-size="11" fill="#94a3b8">pcs</text>
      </svg>
      <ul class="dash-legend">
        @forelse($donutSegments as $i => $seg)
          <li><span class="dash-dot" style="background:{{ $donutColors[$i % count($donutColors)] }}"></span>{{ $seg['name'] }} {{ number_format($seg['pct']) }}%</li>
        @empty
          <li>Stock abhi khali hai</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>

<div class="dash-strip">
  <h3>Recent Sales + Warranty</h3>
  <div class="dash-strip-line">
    @forelse($recentSales as $sale)
      <span>{{ $sale->invoice_no }} &nbsp; Rs {{ number_format($sale->total) }} {{ $sale->remaining() > 0 ? 'Baqaya Rs '.number_format($sale->remaining()) : 'Paid' }}</span>
    @empty
      <span>Abhi koi sale nahi</span>
    @endforelse
    <span>Warranty Pending {{ number_format($pendingClaims) }}</span>
    <span>Old Battery Stock {{ number_format($oldStockQty) }}</span>
    <span>Active Warranty {{ number_format($activeWarranty) }}</span>
  </div>
</div>

@php
  $moneyCards = [
    ['label' => 'Today Sale', 'value' => 'Rs '.number_format($todaySales), 'note' => $todaySalesCount.' sale aaj', 'tone' => '#059669', 'soft' => '#ecfdf5',
     'icon' => '<path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 7h6M9 11h6"/>'],
    ['label' => 'Today Net Cash', 'value' => 'Rs '.number_format($todayNetCash), 'note' => 'Cash in − cash out aaj', 'tone' => '#0a3a5c', 'soft' => '#e8eff5',
     'icon' => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 12h.01M18 12h.01"/>'],
    ['label' => 'Today Expense', 'value' => 'Rs '.number_format($todayExpense), 'note' => 'Aaj ke kharchay', 'tone' => '#d97706', 'soft' => '#fffbeb',
     'icon' => '<path d="M12 2v20M17 5.5c-.8-1.4-2.7-2-5-2-3 0-5 1.6-5 4 0 5.4 10 3.2 10 8 0 2.4-2.2 4-5 4-2.6 0-4.6-.9-5.4-2.6"/>'],
    ['label' => 'Customer Receivable', 'value' => 'Rs '.number_format($receivable), 'note' => 'Customers se lena hai', 'tone' => '#7c3aed', 'soft' => '#f5f3ff',
     'icon' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 6.3M18.5 15.4c1.6.7 2.7 2.2 3 4.6"/>'],
    ['label' => 'Supplier Payable', 'value' => 'Rs '.number_format($supplierPayable), 'note' => 'Suppliers ko dena hai', 'tone' => '#dc2626', 'soft' => '#fef2f2',
     'icon' => '<path d="M3 21h18M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/>'],
  ];
  $stockCards = [
    ['label' => 'Total Products', 'value' => number_format($productsCount), 'note' => 'Total items', 'tone' => '#0a3a5c', 'soft' => '#e8eff5',
     'icon' => '<rect x="7" y="7" width="10" height="13" rx="2"/><path d="M10 7V4h4v3M10.5 13.5 12 11l1.5 2.5M12 11v5"/>'],
    ['label' => 'Total Stock', 'value' => number_format($totalStock), 'note' => 'Batteries in stock', 'tone' => '#059669', 'soft' => '#ecfdf5',
     'icon' => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>'],
    ['label' => 'Stock Value', 'value' => 'Rs '.number_format($stockValue), 'note' => 'Purchase price par', 'tone' => '#d97706', 'soft' => '#fffbeb',
     'icon' => '<path d="M12 2v20M17 5.5c-.8-1.4-2.7-2-5-2-3 0-5 1.6-5 4 0 5.4 10 3.2 10 8 0 2.4-2.2 4-5 4-2.6 0-4.6-.9-5.4-2.6"/>'],
    ['label' => 'Low Stock Products', 'value' => number_format($lowStock->count()), 'note' => 'Min stock se kam', 'tone' => '#dc2626', 'soft' => '#fef2f2', 'alert' => $lowStock->isNotEmpty(),
     'icon' => '<path d="M12 3 2.5 20h19z"/><path d="M12 10v4M12 17.5h.01"/>'],
  ];
  $serviceCards = [
    ['label' => 'Old Battery Stock', 'value' => number_format($oldStockQty), 'note' => 'Purani batteries', 'tone' => '#0f766e', 'soft' => '#f0fdfa',
     'icon' => '<path d="M21 12a9 9 0 1 1-2.6-6.4"/><path d="M21 3v6h-6"/>'],
    ['label' => 'Old Stock Value', 'value' => 'Rs '.number_format($oldStockValue), 'note' => 'Exchange value', 'tone' => '#0a3a5c', 'soft' => '#e8eff5',
     'icon' => '<rect x="7" y="7" width="10" height="13" rx="2"/><path d="M10 7V4h4v3"/>'],
    ['label' => 'Active Warranty', 'value' => number_format($activeWarranty), 'note' => 'Chal rahi warranty', 'tone' => '#059669', 'soft' => '#ecfdf5',
     'icon' => '<path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5z"/><path d="m9 12 2 2 4-4"/>'],
    ['label' => 'Expiring Soon Warranty', 'value' => number_format($expiringSoonWarranty), 'note' => '30 din mein khatam', 'tone' => '#d97706', 'soft' => '#fffbeb',
     'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
    ['label' => 'Pending Claims', 'value' => number_format($pendingClaims), 'note' => 'Claim pending hain', 'tone' => '#dc2626', 'soft' => '#fef2f2', 'alert' => $pendingClaims > 0,
     'icon' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>'],
  ];
@endphp

<div class="dash-section">
  <h3 class="dash-section-title">Aaj Ka Hisaab</h3>
  <div class="dash-grid dash-grid-money">
    @foreach($moneyCards as $card)
    <div class="dash-card" style="--dash-tone:{{ $card['tone'] }};--dash-soft:{{ $card['soft'] }}">
      <div class="dash-card-top"><p class="dash-label">{{ $card['label'] }}</p><span class="dash-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $card['icon'] !!}</svg></span></div>
      <p class="dash-value">{{ $card['value'] }}</p>
      <p class="dash-note">{{ $card['note'] }}</p>
    </div>
    @endforeach
  </div>
</div>

<div class="dash-section">
  <h3 class="dash-section-title">Stock &amp; Products</h3>
  <div class="dash-grid dash-grid-stock">
    @foreach($stockCards as $card)
    <div class="dash-card {{ !empty($card['alert']) ? 'dash-alert' : '' }}" style="--dash-tone:{{ $card['tone'] }};--dash-soft:{{ $card['soft'] }}">
      <div class="dash-card-top"><p class="dash-label">{{ $card['label'] }}</p><span class="dash-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $card['icon'] !!}</svg></span></div>
      <p class="dash-value">{{ $card['value'] }}</p>
      <p class="dash-note">{{ $card['note'] }}</p>
    </div>
    @endforeach
  </div>
</div>

<div class="dash-section">
  <h3 class="dash-section-title">Old Battery &amp; Warranty</h3>
  <div class="dash-grid dash-grid-service">
    @foreach($serviceCards as $card)
    <div class="dash-card {{ !empty($card['alert']) ? 'dash-alert' : '' }}" style="--dash-tone:{{ $card['tone'] }};--dash-soft:{{ $card['soft'] }}">
      <div class="dash-card-top"><p class="dash-label">{{ $card['label'] }}</p><span class="dash-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $card['icon'] !!}</svg></span></div>
      <p class="dash-value">{{ $card['value'] }}</p>
      <p class="dash-note">{{ $card['note'] }}</p>
    </div>
    @endforeach
  </div>
</div>

<div class="dash-bottom {{ $lowStock->isNotEmpty() ? 'dash-bottom-has-low' : '' }}">
  @if($lowStock->isNotEmpty())
  <div class="dash-panel">
    <h3>Low Stock Alert</h3>
    <ul class="dash-low-list">
      @foreach($lowStock as $p)<li><span>{{ $p->brand->name }} — {{ $p->name }} ({{ $p->sku }})</span><span class="dash-low-stock">Stock: {{ $p->current_stock }} / Min: {{ $p->min_stock }}</span></li>@endforeach
    </ul>
    @can('inventory.view')<a href="{{ route('inventory.index', ['filter'=>'low']) }}" class="btn-primary mt-4">Inventory dekhen</a>@endcan
  </div>
  @endif
  <div class="dash-panel">
    <h3>Aap ka Role</h3>
    <p class="dash-role-text">{{ auth()->user()->getRoleNames()->join(', ') }} — aap ko sirf wohi pages nazar ayenge jin ki permission aap ke role ko hai.</p>
    <div class="dash-role-links">
      @can('products.view')<a href="{{ route('products.index') }}" class="btn-primary">Products dekhen</a>@endcan
      @can('inventory.view')<a href="{{ route('inventory.index') }}" class="btn-light">Inventory</a>@endcan
      @can('users.view')<a href="{{ route('users.index') }}" class="btn-light">Users dekhen</a>@endcan
      <a href="{{ route('home') }}" class="btn-light">Homepage</a>
    </div>
  </div>
</div>
@endsection
