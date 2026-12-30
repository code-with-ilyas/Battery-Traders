@extends('layouts.app') @section('title','Customer Ledger') @section('content')
<style>
.led-wrap{display:grid;grid-template-columns:320px 1fr;gap:16px;align-items:start}
.led-card{background:#fff;border:1px solid #dbe4f0;border-radius:14px;padding:16px;box-shadow:0 2px 10px rgba(7,31,77,.06)}
.led-cust{display:flex;gap:10px;align-items:center;padding:10px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:8px;text-decoration:none;color:#0f172a}
.led-cust.active{background:#eff6ff;border-color:#2563eb}
.led-ava{width:40px;height:40px;border-radius:50%;background:#071f4d;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none}
.led-top{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px}.led-small{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;font-size:13px;font-weight:800;text-decoration:none;border:1px solid #cbd5e1;background:#fff;color:#071f4d;cursor:pointer}.led-small.led-pdf{color:#b91c1c;border-color:#fecaca}.led-small.led-wa{background:#16a34a;color:#fff;border-color:#16a34a}
.led-btn{display:block;width:100%;text-align:center;padding:11px;border-radius:9px;font-weight:800;text-decoration:none;margin-top:9px;border:1px solid #cbd5e1;background:#fff;color:#071f4d;cursor:pointer}
.led-pdf{color:#b91c1c;border-color:#fecaca}.led-wa{background:#16a34a;color:#fff;border-color:#16a34a}
.led-head{display:flex;gap:18px;align-items:center;border-bottom:4px solid #071f4d;padding-bottom:12px}
.led-head img{width:150px;max-height:95px;object-fit:contain}
.led-head h1{font-size:34px;font-weight:900;color:#071f4d;margin:0;line-height:1}
.led-urdu{font-size:26px;font-weight:800;color:#15803d;margin:2px 0}
.led-band{background:#071f4d;color:#fff;text-align:center;font-size:24px;font-weight:900;padding:9px;border-radius:6px;margin:14px 0 6px;letter-spacing:1px}
.led-table{width:100%;border-collapse:collapse;font-size:14px}
.led-table th{background:#071f4d;color:#fff;text-align:left;padding:10px}
.led-table td{padding:9px 10px;border-bottom:1px solid #e2e8f0}
.led-table .r{text-align:right}.led-table th.r{text-align:right}
@media(max-width:1000px){.led-wrap{grid-template-columns:1fr}}
@media print{.led-left,.led-top,.led-noprint{display:none!important}.led-wrap{grid-template-columns:1fr}body{background:#fff}}
</style>
<div class="led-wrap">
  <div class="led-left">
    <div class="led-card">
      <h3 style="margin:0;font-weight:900;color:#071f4d">Filters</h3>
      <p style="color:#64748b;font-size:13px;margin:2px 0 12px">Ledger Period &amp; Customer</p>
      <label class="label">Search Customer</label>
      <input id="ledSearch" class="input" placeholder="Search customer name, WhatsApp...">
      <div id="ledList" style="margin-top:12px;max-height:340px;overflow:auto">
        @foreach($customers as $cu)
        <a class="led-cust {{ $cu->id===$item->id?'active':'' }}" data-search="{{ strtolower($cu->name.' '.($cu->whatsapp ?: $cu->phone)) }}" href="{{ route('customers.show',$cu) }}?{{ http_build_query(array_filter(['month'=>$month,'from'=>$month?null:$from->toDateString(),'to'=>$month?null:$to->toDateString()])) }}">
          <span class="led-ava">{{ collect(explode(' ',trim($cu->name)))->filter()->take(2)->map(fn($p)=>mb_strtoupper(mb_substr($p,0,1)))->join('') }}</span>
          <span style="flex:1;min-width:0"><b>{{ $cu->name }}</b><br><small style="color:#64748b">{{ $cu->address }}<br>{{ $cu->whatsapp ?: $cu->phone }}</small></span>
          <span style="text-align:right"><b>Rs {{ number_format($cu->balance(),2) }}</b><br><small style="color:#64748b">Due</small></span>
        </a>
        @endforeach
      </div>
    </div>
    <div class="led-card" style="margin-top:14px">
      <form method="GET" action="{{ route('customers.show',$item) }}">
        <label class="label">Month Wise</label>
        <input type="month" name="month" value="{{ $month }}" class="input" onchange="this.form.submit()">
      </form>
      <p style="text-align:center;color:#94a3b8;margin:10px 0">— OR —</p>
      <form method="GET" action="{{ route('customers.show',$item) }}">
        <label class="label">Custom Date</label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
          <div><small>From</small><input type="date" name="from" value="{{ $from->toDateString() }}" class="input" onchange="this.form.submit()"></div>
          <div><small>To</small><input type="date" name="to" value="{{ $to->toDateString() }}" class="input" onchange="this.form.submit()"></div>
        </div>
      </form>
      <p style="background:#eff6ff;border-radius:9px;padding:10px;font-size:13px;color:#334155">Ledger shows all debit &amp; credit entries for the selected period. PDF save karke WhatsApp par send kar dein.</p>
    </div>
    @can('customers.payment')
    <div class="led-card" style="margin-top:14px">
      <h3 style="margin:0 0 10px;font-weight:900;color:#071f4d">Payment Karain</h3>
      <form method="POST" action="{{ route('customers.pay',$item) }}">@csrf
        <label class="label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="input" required>
        <label class="label" style="margin-top:8px">Date *</label><input type="date" name="payment_date" value="{{ now()->toDateString() }}" class="input" required>
        <label class="label" style="margin-top:8px">Method</label>
        <select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option>{{ $m }}</option>@endforeach</select>
        <label class="label" style="margin-top:8px">Note</label><input name="note" class="input">
        <button class="led-btn" style="background:#059669;color:#fff;border-color:#059669">Save Payment</button>
      </form>
    </div>
    @endcan
  </div>
      <div class="led-top">
      <a class="led-small" href="{{ route('customers.index') }}">← Back</a>
      <a class="led-small led-pdf" href="{{ route('customers.ledger.pdf',$item) }}?{{ http_build_query(array_filter(['month'=>$month,'from'=>$month?null:$from->toDateString(),'to'=>$month?null:$to->toDateString()])) }}">Download PDF</a>
      @if($item->whatsappLedgerUrl())<a class="led-small led-wa" target="_blank" rel="noopener" href="{{ $item->whatsappLedgerUrl() }}">WhatsApp Send</a>@endif
      <button class="led-small" type="button" onclick="window.print()">Print A4</button>
    </div>
<div class="led-card">
    <div class="led-head">
      <img src="{{ \App\Models\Setting::logoUrl() }}" alt="SBT">
      <div style="flex:1">
        <h1>SANAN BATTERY TRADERS</h1>
        <p class="led-urdu">سنان بیٹری ٹریڈرز</p>
        <p style="margin:0;font-weight:700">Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar</p>
        <p style="margin:2px 0 0;font-weight:800">WhatsApp 03336268019 &nbsp;•&nbsp; 03139777379</p>
        <p style="margin:2px 0 0;font-weight:800">Meezan Bank IBAN: PK84 MEZN 0007 1401 1240 7190</p>
      </div>
    </div>
    <div class="led-band">CUSTOMER LEDGER</div>
    <p style="text-align:center;font-weight:700;color:#475569">Period: {{ $from->format('d-M-Y') }} to {{ $to->format('d-M-Y') }}</p>
    <div style="display:grid;grid-template-columns:2fr 1fr 1.4fr 1fr;gap:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;margin-bottom:14px">
      <div><small style="color:#64748b">Customer</small><br><b style="font-size:19px">{{ $item->name }}</b></div>
      <div><small style="color:#64748b">WhatsApp</small><br><b>{{ $item->whatsapp ?: $item->phone }}</b></div>
      <div><small style="color:#64748b">Address</small><br><b>{{ $item->address ?: '-' }}</b></div>
      <div style="background:#071f4d;color:#fff;border-radius:9px;padding:10px"><small>Closing Balance</small><br><b style="font-size:19px">Rs {{ number_format($closing,2) }} {{ $closing>0?'(+)':'' }}</b><br><small>Receivable</small></div>
    </div>
    <div style="overflow-x:auto">
    <table class="led-table">
      <thead><tr><th>S.No</th><th>Date</th><th>Transaction No</th><th>Qty</th><th>Memo / Description</th><th class="r">Debit (Rs)</th><th class="r">Credit (Rs)</th><th class="r">Running Total (Rs)</th></tr></thead>
      <tbody>
        <tr style="background:#eff6ff;font-weight:800"><td>-</td><td>{{ $from->format('d-M-Y') }}</td><td>OB</td><td>-</td><td>Opening Balance</td><td class="r">-</td><td class="r">-</td><td class="r">{{ number_format($opening,2) }}</td></tr>
        @forelse($entries as $i=>$e)
        <tr>
          <td>{{ $i+1 }}</td><td>{{ $e['date']->format('d-M-Y') }}</td>
          <td>@if($e['sale'])<a href="{{ route('sales.show',$e['sale']) }}">{{ $e['no'] }}</a>@else{{ $e['no'] }}@endif</td>
          <td>{{ $e['qty'] ?: '-' }}</td>
          <td>{{ $e['memo'] }}
            @if($e['payment']) @can('customers.payment')<form method="POST" action="{{ route('customers.payments.destroy',[$item,$e['payment']]) }}" style="display:inline" onsubmit="return confirm('Payment delete karen?')">@csrf @method('DELETE')<button class="led-noprint" title="Delete payment" style="border:0;background:none;color:#dc2626;cursor:pointer">🗑</button></form>@endcan @endif
          </td>
          <td class="r">{{ $e['debit'] ? number_format($e['debit'],2) : '-' }}</td>
          <td class="r">{{ $e['credit'] ? number_format($e['credit'],2) : '-' }}</td>
          <td class="r" style="font-weight:800">{{ number_format($e['running'],2) }}</td>
        </tr>
        @empty<tr><td colspan="8" style="text-align:center;padding:26px;color:#64748b">Is period mein koi entry nahi.</td></tr>@endforelse
      </tbody>
      <tfoot><tr style="background:#f1f5f9;font-weight:900">
        <td colspan="5">Totals — {{ $entries->count() }} Entries (Including Opening Balance)</td>
        <td class="r">{{ number_format($totalDebit,2) }}</td>
        <td class="r" style="color:#15803d">{{ number_format($totalCredit,2) }}</td>
        <td class="r" style="background:#071f4d;color:#fff">Balance Due {{ number_format($closing,2) }} {{ $closing>0?'(+)':'' }}</td>
      </tr></tfoot>
    </table>
    </div>
    <p style="display:flex;justify-content:space-between;color:#475569;font-size:13px;margin-top:14px">
      <span>Prepared by: <b>Sanan Battery Traders</b> | Computer Generated Ledger</span>
      <span>E &amp; OE. Please verify your balance. For queries contact: 0333 6268019</span>
    </p>
  </div>
</div>
<script>
document.getElementById('ledSearch').addEventListener('input',function(){
  var q=this.value.toLowerCase();
  document.querySelectorAll('#ledList .led-cust').forEach(function(el){
    el.style.display=el.dataset.search.indexOf(q)>-1?'flex':'none';
  });
});
</script>
@endsection
