@extends('layouts.app') @section('title','Sell Old Battery') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">Sell Old Battery</h2><p class="form-sub">Sold amount likhen — profit/loss khud calculate hoga</p></div><div class="form-actions"><a href="{{ route('old-batteries.index') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Sold Karain</button></div></div>

<div class="flex items-center gap-4 rounded-xl bg-slate-50 p-3"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayName()"/>
<div><p class="font-bold text-slate-900">{{ $item->displayName() }} — {{ $item->condition }}</p>
<p class="text-sm text-slate-500">Qty {{ $item->quantity }} • Exchange value Rs {{ number_format($item->exchange_value) }} • {{ $item->customer?->name ?? 'Walk-in' }}{{ $item->sale?' • '.$item->sale->invoice_no:'' }}</p></div></div>
<form method="POST" action="{{ route('old-batteries.sell.store',$item) }}" id="mainForm" class="form-card form-grid form-cols-2">@csrf
<div><label class="label">Sold Amount (Rs) *</label><input type="number" step="0.01" min="0" name="sold_amount" id="soldAmount" value="{{ old('sold_amount') }}" class="input" required></div>
<div><label class="label">Sold Date *</label><input type="date" name="sold_date" value="{{ old('sold_date',now()->toDateString()) }}" class="input" required></div>
<div><label class="label">Note — kis ko bechi</label><input name="sold_note" value="{{ old('sold_note') }}" class="input"></div>
<div class="rounded-xl bg-slate-50 p-4 text-center"><p class="text-sm font-semibold text-slate-500">Profit / Loss</p><p id="profitShow" class="text-2xl font-extrabold text-[#071f4d]">Rs 0</p></div>
</form></div>
<script>
const base={{ (float)$item->exchange_value }},input=document.getElementById('soldAmount'),show=document.getElementById('profitShow');
function calc(){const p=(+input.value||0)-base;show.textContent=(p<0?'Loss Rs ':'Profit Rs ')+Math.abs(Math.round(p)).toLocaleString('en-PK');show.className='text-2xl font-extrabold '+(p>=0?'text-emerald-700':'text-red-600')}
input.addEventListener('input',calc);calc();
</script>
@endsection
