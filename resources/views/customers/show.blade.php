@extends('layouts.app') @section('title','Customer Ledger') @section('content')
<style>
.led-page{max-width:1280px;margin:0 auto;display:flex;flex-direction:column;gap:12px}
.led-card{background:#fff;border:1px solid #dbe4f0;border-radius:16px;padding:16px 20px;box-shadow:0 2px 12px rgba(7,31,77,.06)}
.led-topgrid{display:grid;grid-template-columns:1.15fr 1fr;gap:18px;align-items:stretch}
.led-toolbar{display:flex;flex-direction:column;gap:12px;min-width:0}
.led-title-row{display:flex;flex-direction:column;align-items:flex-start;gap:8px}
.led-title-row h2{margin:0;font-size:20px;font-weight:900;color:#071f4d}
.led-title-row p{margin:2px 0 0;color:#64748b;font-size:13px}
.led-top{display:flex;flex-wrap:wrap;gap:8px}
.led-small{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:800;text-decoration:none;border:1px solid #cbd5e1;background:#fff;color:#071f4d;cursor:pointer}
.led-small.led-pdf{color:#b91c1c;border-color:#fecaca;background:#fef2f2}
.led-small.led-wa{background:#16a34a;color:#fff;border-color:#16a34a}
.led-filters{display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:end}
.led-filters .label{display:block;margin-bottom:6px}
.led-search{position:relative}
.led-results{position:absolute;left:0;right:0;top:calc(100% + 6px);background:#fff;border:1px solid #dbe4f0;border-radius:12px;box-shadow:0 14px 34px rgba(7,31,77,.16);max-height:320px;overflow:auto;z-index:60;display:none}
.led-results.open{display:block}
.led-cust{display:flex;gap:12px;align-items:center;padding:11px 14px;text-decoration:none;color:#0f172a;border-bottom:1px solid #f1f5f9}
.led-cust:last-child{border-bottom:0}
.led-cust:hover{background:#f8fafc}
.led-cust.active{background:#eff6ff}
.led-ava{width:40px;height:40px;border-radius:50%;background:#071f4d;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none}
.led-brand{border-left:1px solid #e2e8f0;padding-left:18px;min-width:0;display:flex;align-items:center}
.led-headers{display:grid;grid-template-columns:1fr 1.5fr;gap:14px;align-items:stretch;border-bottom:3px solid #071f4d;padding-bottom:12px;margin-bottom:14px}
.led-head{display:flex;gap:12px;align-items:center;min-width:0}
.led-head img{width:92px;max-height:72px;object-fit:contain;flex:none}
.led-head h1{font-size:23px;font-weight:900;color:#071f4d;margin:0;line-height:1.05;white-space:nowrap}
.led-urdu{font-size:18px;font-weight:800;color:#15803d;margin:1px 0;line-height:1.15}
.led-head p{font-size:12.5px}
.led-side{display:flex;flex-direction:column;gap:8px;min-width:0}
.led-band{background:#071f4d;color:#fff;text-align:center;font-size:18px;font-weight:900;padding:7px 10px;border-radius:8px;letter-spacing:1px}
.led-period{text-align:center;font-weight:700;color:#475569;font-size:12.5px;margin:0}
.led-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;font-size:13px;flex:1}
.led-table{width:100%;border-collapse:collapse;font-size:14.5px}
.led-table th{background:#071f4d;color:#fff;text-align:left;padding:12px}
.led-table td{padding:11px 12px;border-bottom:1px solid #e2e8f0}
.led-table tbody tr:nth-child(even){background:#f8fafc}
.led-table .r{text-align:right}.led-table th.r{text-align:right}
.led-pay{display:grid;grid-template-columns:1fr 1fr 1fr 1.4fr auto;gap:14px;align-items:end}
.led-pay .label{display:block;margin-bottom:6px}
.led-save{padding:11px 26px;border-radius:9px;font-weight:800;background:#059669;color:#fff;border:1px solid #059669;cursor:pointer;white-space:nowrap}
@media(max-width:1000px){.led-topgrid{grid-template-columns:1fr}.led-brand{border-left:0;padding-left:0;border-top:1px solid #e2e8f0;padding-top:12px}.led-pay{grid-template-columns:1fr 1fr}.led-headers{grid-template-columns:1fr}.led-head h1{white-space:normal}}
@media(max-width:560px){.led-filters,.led-pay{grid-template-columns:1fr}.led-card{padding:18px}.led-head{flex-direction:column;text-align:center}}
@media print{.led-toolbar,.led-pay-card,.led-noprint{display:none!important}.led-topgrid{grid-template-columns:1fr}.led-brand{border:0;padding:0}.led-card{border:0;box-shadow:none;padding:0}body{background:#fff}}
</style>
<div class="led-page">
  <div class="led-card led-topgrid">
   <div class="led-toolbar">
    <div class="led-title-row">
      <div>
        <h2>Filters</h2>
        <p>Customer search karein, month ya custom date select karein — ledger khud badal jayega.</p>
      </div>
      <div class="led-top">
        <a class="led-small" href="{{ route('customers.index') }}">← Back</a>
        <a class="led-small led-pdf" href="{{ route('customers.ledger.pdf',$item) }}?{{ http_build_query(array_filter(['month'=>$month,'from'=>$month?null:$from->toDateString(),'to'=>$month?null:$to->toDateString()])) }}">Download PDF</a>
        @if($item->whatsappLedgerUrl())<a class="led-small led-wa" target="_blank" rel="noopener" href="{{ $item->whatsappLedgerUrl() }}">WhatsApp Send</a>@endif
        <button class="led-small" type="button" onclick="window.print()">Print A4</button>
      </div>
    </div>
    <div class="led-filters">
      <div class="led-search">
        <label class="label">Search Customer</label>
        <input id="ledSearch" class="input" placeholder="Search customer name, WhatsApp..." autocomplete="off">
        <div id="ledList" class="led-results">
          @foreach($customers as $cu)
          <a class="led-cust {{ $cu->id===$item->id?'active':'' }}" data-search="{{ strtolower($cu->name.' '.($cu->whatsapp ?: $cu->phone)) }}" href="{{ route('customers.show',$cu) }}?{{ http_build_query(array_filter(['month'=>$month,'from'=>$month?null:$from->toDateString(),'to'=>$month?null:$to->toDateString()])) }}">
            <span class="led-ava">{{ collect(explode(' ',trim($cu->name)))->filter()->take(2)->map(fn($p)=>mb_strtoupper(mb_substr($p,0,1)))->join('') }}</span>
            <span style="flex:1;min-width:0"><b>{{ $cu->name }}</b><br><small style="color:#64748b">{{ $cu->address }} {{ $cu->whatsapp ?: $cu->phone }}</small></span>
            <span style="text-align:right"><b>Rs {{ number_format($cu->balance(),2) }}</b><br><small style="color:#64748b">Due</small></span>
          </a>
          @endforeach
        </div>
      </div>
      <form method="GET" action="{{ route('customers.show',$item) }}">
        <label class="label">Month Wise</label>
        <input type="month" name="month" value="{{ $month }}" class="input" onchange="this.form.submit()">
      </form>
      <form method="GET" action="{{ route('customers.show',$item) }}" style="display:contents">
        <div>
          <label class="label">Custom Date — From</label>
          <input type="date" name="from" value="{{ $from->toDateString() }}" class="input" onchange="this.form.submit()">
        </div>
        <div>
          <label class="label">Custom Date — To</label>
          <input type="date" name="to" value="{{ $to->toDateString() }}" class="input" onchange="this.form.submit()">
        </div>
      </form>
    </div>
   </div>
   <div class="led-brand">
      <div class="led-head">
        <img src="{{ \App\Models\Setting::logoUrl() }}" alt="SBT">
        <div style="min-width:0">
          <h1>SANAN BATTERY TRADERS</h1>
          <p class="led-urdu">سنان بیٹری ٹریڈرز</p>
          @if(\App\Models\Setting::companyAddress())<p dir="auto" style="margin:0;font-weight:700;unicode-bidi:isolate">{{ \App\Models\Setting::companyAddress() }}</p>@endif
          @php $ledNums=array_filter([\App\Models\Setting::companyWhatsapp() ? 'WhatsApp '.\App\Models\Setting::companyWhatsapp() : '', \App\Models\Setting::companyPhone()] ); @endphp
          @if($ledNums)<p style="margin:2px 0 0;font-weight:800">{{ implode(' • ', $ledNums) }}</p>@endif
          @php $ledBank=trim(\App\Models\Setting::bankName().(\App\Models\Setting::bankIban() ? ' IBAN: '.\App\Models\Setting::bankIban() : '')); @endphp
          @if($ledBank)<p style="margin:2px 0 0;font-weight:800">{{ $ledBank }}</p>@endif
        </div>
      </div>
   </div>
  </div>

  <div class="led-card">
    <div class="led-headers">
      <div class="led-side">
        <div class="led-band">CUSTOMER LEDGER</div>
        <p class="led-period">Period: {{ $from->format('d-M-Y') }} to {{ $to->format('d-M-Y') }}</p>
      </div>
        <div class="led-meta">
          <div><small style="color:#64748b">Customer</small><br><b style="font-size:16px">{{ $item->name }}</b></div>
          <div style="background:#071f4d;color:#fff;border-radius:8px;padding:7px 10px"><small>Closing Balance</small><br><b style="font-size:16px">Rs {{ number_format($closing,2) }} {{ $closing>0?'(+)':'' }}</b> <small>Receivable</small></div>
          <div><small style="color:#64748b">WhatsApp</small><br><b>{{ $item->whatsapp ?: $item->phone }}</b></div>
          <div><small style="color:#64748b">Address</small><br><b>{{ $item->address ?: '-' }}</b></div>
        </div>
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
        @empty<tr><td colspan="8" style="text-align:center;padding:30px;color:#64748b">Is period mein koi entry nahi.</td></tr>@endforelse
      </tbody>
      <tfoot><tr style="background:#f1f5f9;font-weight:900">
        <td colspan="5">Totals — {{ $entries->count() }} Entries (Including Opening Balance)</td>
        <td class="r">{{ number_format($totalDebit,2) }}</td>
        <td class="r" style="color:#15803d">{{ number_format($totalCredit,2) }}</td>
        <td class="r" style="background:#071f4d;color:#fff">Balance Due {{ number_format($closing,2) }} {{ $closing>0?'(+)':'' }}</td>
      </tr></tfoot>
    </table>
    </div>
    <p style="display:flex;flex-wrap:wrap;gap:8px;justify-content:space-between;color:#475569;font-size:13px;margin:16px 0 0">
      <span>Prepared by: <b>Sanan Battery Traders</b> | Computer Generated Ledger</span>
      <span>E &amp; OE. Please verify your balance.@if(\App\Models\Setting::companyWhatsapp()) For queries contact: {{ \App\Models\Setting::companyWhatsapp() }}@endif</span>
    </p>
  </div>

  @can('customers.payment')
  <div class="led-card led-pay-card">
    <h3 style="margin:0 0 14px;font-weight:900;color:#071f4d">Payment Karain</h3>
    <form method="POST" action="{{ route('customers.pay',$item) }}" class="led-pay">@csrf
      <div><label class="label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="input" required></div>
      <div><label class="label">Date *</label><input type="date" name="payment_date" value="{{ now()->toDateString() }}" class="input" required></div>
      <div><label class="label">Method</label>
        <select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option>{{ $m }}</option>@endforeach</select></div>
      <div><label class="label">Note</label><input name="note" class="input"></div>
      <button class="led-save">Save Payment</button>
    </form>
  </div>
  @endcan
</div>
<script>
(function(){
  var input=document.getElementById('ledSearch'), list=document.getElementById('ledList');
  function filter(){
    var q=input.value.toLowerCase(), any=false;
    list.querySelectorAll('.led-cust').forEach(function(el){
      var show=el.dataset.search.indexOf(q)>-1;
      el.style.display=show?'flex':'none';
      if(show) any=true;
    });
    list.classList.toggle('open', any);
  }
  input.addEventListener('focus',filter);
  input.addEventListener('input',filter);
  document.addEventListener('click',function(e){
    if(!e.target.closest('.led-search')) list.classList.remove('open');
  });
})();
</script>
@endsection
