@extends('layouts.app') @section('title',$item->exists?'Edit Warranty':'Add Warranty') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $item->exists?'Edit Warranty':'Add Warranty' }}</h2><p class="form-sub">Customer, battery, invoice aur serial likhen — expiry date purchase date + warranty months se khud ban jayegi.</p></div><div class="form-actions"><a href="{{ route('warranties.index') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Warranty</button></div></div>

<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('warranties.update',$item):route('warranties.store') }}" id="mainForm" class="form-card form-grid form-cols-4">@csrf @if($item->exists)@method('PUT')@endif
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="label">Customer</label><select name="customer_id" class="input"><option value="">Walk-in / Manual naam likhen</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id',$item->customer_id)==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }}</option>@endforeach</select></div>
<div><label class="label">Sale / Invoice (agar hai)</label><select name="sale_id" class="input"><option value="">Manual warranty</option>@foreach($sales as $s)<option value="{{ $s->id }}" @selected(old('sale_id',$item->sale_id)==$s->id)>{{ $s->invoice_no }} — {{ $s->customerName() }} ({{ $s->sale_date->format('d-m-Y') }})</option>@endforeach</select></div>
</div>
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="label">Customer Name</label><input name="customer_name" value="{{ old('customer_name',$item->customer_name) }}" class="input" placeholder="Walk-in customer ka naam"></div>
<div><label class="label">Customer Phone</label><input name="customer_phone" value="{{ old('customer_phone',$item->customer_phone) }}" class="input" placeholder="03xx xxxxxxx"></div>
</div>
<div class="form-span-2"><label class="label">Product</label><select name="product_id" class="input"><option value="">Manual brand/model likhen</option>@foreach($products as $p)<option value="{{ $p->id }}" data-warranty="{{ $p->warranty_months }}" @selected(old('product_id',$item->product_id)==$p->id)>{{ $p->brand?->name }} {{ $p->name }}{{ $p->model?' '.$p->model:'' }} ({{ $p->sku }}) — {{ $p->warranty_months }} months</option>@endforeach</select></div>
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="label">Brand</label><input name="brand_name" value="{{ old('brand_name',$item->brand_name) }}" class="input" placeholder="Pronix / Osaka / Phoenix"></div>
<div><label class="label">Model</label><input name="model" value="{{ old('model',$item->model) }}" class="input"></div>
</div>
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="label">Invoice Number</label><input name="invoice_no" value="{{ old('invoice_no',$item->invoice_no) }}" class="input" placeholder="INV-0001"></div>
<div><label class="label">Serial Number</label><input name="serial_no" value="{{ old('serial_no',$item->serial_no) }}" class="input" placeholder="Battery serial number"></div>
</div>
<div class="grid gap-4 sm:grid-cols-3">
<div><label class="label">Purchase Date *</label><input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date',$item->purchase_date?->toDateString()??now()->toDateString()) }}" class="input" required></div>
<div><label class="label">Warranty Months *</label><input type="number" min="0" max="120" name="warranty_months" id="warranty_months" value="{{ old('warranty_months',$item->warranty_months??12) }}" class="input" required></div>
<div><label class="label">Expiry Date (auto)</label><input type="date" id="expiry_preview" value="{{ $item->expiry_date?->toDateString() }}" class="input bg-slate-50" readonly></div>
</div>
<x-image-field class="form-span-2" label="Warranty / Battery Image" :url="$item->image ? asset($item->image) : null" :alt="$item->displayProduct()"/>
<div class="form-span-2"><label class="label">Note</label><input name="note" value="{{ old('note',$item->note) }}" class="input"></div>
</form></div>
<script>
(function(){var p=document.getElementById('purchase_date'),m=document.getElementById('warranty_months'),e=document.getElementById('expiry_preview'),prod=document.querySelector('select[name=product_id]');
function calc(){if(!p.value)return;var d=new Date(p.value+'T00:00:00');d.setMonth(d.getMonth()+parseInt(m.value||0));e.value=d.toISOString().slice(0,10);}
p.addEventListener('change',calc);m.addEventListener('input',calc);
if(prod)prod.addEventListener('change',function(){var o=prod.options[prod.selectedIndex];if(o&&o.dataset.warranty&&parseInt(o.dataset.warranty)>0){m.value=o.dataset.warranty;calc();}});
calc();})();
</script>
@endsection
