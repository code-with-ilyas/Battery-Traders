@extends('layouts.app') @section('title','POS Sale') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">POS Sale</h2><p class="form-sub">Walk-in ya customer select karen, product search karke add karen — total khud ban jayega, stock auto kam hoga.</p></div><div class="form-actions"><a href="{{ route('sales.index') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Sale</button></div></div>

@if($products->isEmpty())<div class="form-span-all rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Pehle product banayen. <a class="underline" href="{{ route('products.create') }}">Add Product</a></div>@endif
<form method="POST" enctype="multipart/form-data" action="{{ route('sales.store') }}" id="mainForm" class="form-card form-grid form-cols-3">@csrf
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Customer</label><select name="customer_id" class="input"><option value="">Walk-in Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }} — Balance Rs {{ number_format($c->balance()) }}</option>@endforeach</select></div>
<div><label class="label">Price Type *</label><select name="price_type" id="priceType" class="input"><option value="retail" @selected(old('price_type','retail')==='retail')>Retail Price</option><option value="wholesale" @selected(old('price_type')==='wholesale')>Wholesale Price</option></select></div>
<div><label class="label">Sale Date *</label><input type="date" name="sale_date" value="{{ old('sale_date',now()->toDateString()) }}" class="input" required></div></div>
<div class="form-span-all"><label class="label">Product Search</label><input id="productSearch" class="input" placeholder="Product naam / brand / SKU likhen, list filter ho jayegi..."></div>
<div class="form-span-all form-items overflow-x-auto rounded-xl border border-slate-200"><table class="w-full"><thead class="bg-slate-50"><tr><th class="th w-16">Image</th><th class="th">Product *</th><th class="th w-28">Qty *</th><th class="th w-40">Unit Price *</th><th class="th w-40">Total</th><th class="th w-14"></th></tr></thead><tbody id="rows"></tbody></table></div>
<button type="button" id="addRow" class="btn-light btn-sm form-span-all" style="justify-self:start"><x-btn-icon name="plus"/> Add Product</button>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Discount (Rs)</label><input type="number" step="0.01" min="0" name="discount" id="discount" value="{{ old('discount',0) }}" class="input calc"></div>
<div><label class="label">Paid Amount (Rs)</label><input type="number" step="0.01" min="0" name="paid_amount" id="paid" value="{{ old('paid_amount',0) }}" class="input calc"></div>
<div><label class="label">Payment Method</label><select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option @selected(old('payment_method')===$m)>{{ $m }}</option>@endforeach</select></div></div>

<div class="form-span-all rounded-xl border border-emerald-200 bg-emerald-50/60 p-3">
<label class="flex items-center gap-2 font-bold text-[#071f4d]"><input type="checkbox" name="has_exchange" id="hasExchange" value="1" @checked(old('has_exchange')) class="h-4 w-4 accent-emerald-600"> Old Battery Exchange — customer purani battery de raha hai</label>
<div id="exchangeBox" class="mt-4 space-y-4" @if(!old('has_exchange')) hidden @endif>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Old Battery Brand</label><input name="exchange_brand" value="{{ old('exchange_brand') }}" class="input" placeholder="Osaka / Phoenix / AGS"></div>
<div><label class="label">Model</label><input name="exchange_model" value="{{ old('exchange_model') }}" class="input"></div>
<div><label class="label">Condition</label><select name="exchange_condition" class="input">@foreach(['Good','Used','Weak','Dead','Damaged'] as $c)<option @selected(old('exchange_condition','Used')===$c)>{{ $c }}</option>@endforeach</select></div></div>
<div class="grid gap-4 sm:grid-cols-4"><div><label class="label">Plates</label><input name="exchange_plates" value="{{ old('exchange_plates') }}" class="input" placeholder="13 Plates"></div>
<div><label class="label">Weight (kg)</label><input type="number" step="0.01" min="0" name="exchange_weight" value="{{ old('exchange_weight') }}" class="input"></div>
<div><label class="label">Old Battery Qty</label><input type="number" min="1" name="exchange_quantity" value="{{ old('exchange_quantity',1) }}" class="input"></div>
<div><label class="label">Exchange Value (Rs) *</label><input type="number" step="0.01" min="0" name="exchange_value" id="exchangeValue" value="{{ old('exchange_value',0) }}" class="input calc"></div></div>
<div><label class="label">Old Battery Image</label><input type="file" name="exchange_image" accept="image/*" class="input"></div>
<p class="text-sm font-semibold text-emerald-800">Misal: nayi battery Rs 25,000 − old battery Rs 5,000 = customer payable Rs 20,000. Old battery alag stock mein add ho jayegi.</p>
</div></div>
<div class="form-span-all"><label class="label">Note</label><input name="note" value="{{ old('note') }}" class="input"></div>
<div class="form-span-all form-totals grid gap-3 rounded-xl bg-slate-50 p-4 text-center sm:grid-cols-5"><div><p class="text-sm font-semibold text-slate-500">Subtotal</p><p id="subtotal" class="text-lg font-extrabold text-[#071f4d]">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Old Battery Exchange</p><p id="exchangeShow" class="text-lg font-extrabold text-emerald-700">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Payable Total</p><p id="grand" class="text-lg font-extrabold text-[#071f4d]">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Paid</p><p id="paidShow" class="text-lg font-extrabold text-emerald-700">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Remaining</p><p id="remaining" class="text-lg font-extrabold text-red-600">Rs 0</p></div></div>
</form></div>
<template id="rowTpl"><tr class="row"><td class="td"><img class="thumb hidden h-10 w-10 rounded-lg object-cover" alt=""><span class="thumbEmpty flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-btn-icon name="photo"/></span></td><td class="td"><select class="input product" required><option value="">Product choose karen</option>@foreach($products as $p)<option value="{{ $p->id }}" data-retail="{{ $p->retail_price }}" data-wholesale="{{ $p->wholesale_price ?: $p->retail_price }}" data-image="{{ $p->imageUrl() }}" data-search="{{ strtolower($p->name.' '.($p->brand?->name ?? '').' '.$p->sku) }}">{{ $p->name }}{{ $p->brand?' — '.$p->brand->name:'' }} (Stock: {{ $p->current_stock }})</option>@endforeach</select></td><td class="td"><input type="number" min="1" value="1" class="input qty calc" required></td><td class="td"><input type="number" step="0.01" min="0" value="0" class="input price calc" required></td><td class="td font-bold line">Rs 0</td><td class="td"><button type="button" class="icon-btn danger remove" title="Remove"><x-btn-icon name="trash"/></button></td></tr></template>
<script>
const rows=document.getElementById('rows'),tpl=document.getElementById('rowTpl');let n=0;
const fmt=v=>'Rs '+Math.round(v).toLocaleString('en-PK');
function calc(){let sub=0;document.querySelectorAll('#rows .row').forEach(r=>{const t=(+r.querySelector('.qty').value||0)*(+r.querySelector('.price').value||0);r.querySelector('.line').textContent=fmt(t);sub+=t});
const exch=document.getElementById('hasExchange').checked?(+document.getElementById('exchangeValue').value||0):0;
const grand=sub-(+document.getElementById('discount').value||0)-exch,paid=+document.getElementById('paid').value||0;
subtotal.textContent=fmt(sub);exchangeShow.textContent='− '+fmt(exch);document.getElementById('grand').textContent=fmt(grand);paidShow.textContent=fmt(paid);remaining.textContent=fmt(grand-paid)}
function setPrice(r){const o=r.querySelector('.product').selectedOptions[0];if(!o||!o.value)return;r.querySelector('.price').value=o.dataset[document.getElementById('priceType').value]||0;
const img=r.querySelector('.thumb'),empty=r.querySelector('.thumbEmpty');
if(o.dataset.image){img.src=o.dataset.image;img.classList.remove('hidden');empty.classList.add('hidden')}else{img.classList.add('hidden');empty.classList.remove('hidden')}calc()}
function addRow(){const r=tpl.content.firstElementChild.cloneNode(true);const i=n++;
r.querySelector('.product').name=`items[${i}][product_id]`;r.querySelector('.qty').name=`items[${i}][quantity]`;r.querySelector('.price').name=`items[${i}][unit_price]`;
r.querySelector('.product').addEventListener('change',()=>setPrice(r));
r.querySelector('.remove').addEventListener('click',()=>{if(rows.children.length>1)r.remove();calc()});
r.querySelectorAll('.calc').forEach(el=>el.addEventListener('input',calc));rows.appendChild(r);applySearch();calc()}
function applySearch(){const q=document.getElementById('productSearch').value.trim().toLowerCase();
document.querySelectorAll('#rows .product option').forEach(o=>{if(!o.value)return;o.hidden=q!==''&&!o.dataset.search.includes(q)})}
document.getElementById('productSearch').addEventListener('input',applySearch);
document.getElementById('priceType').addEventListener('change',()=>document.querySelectorAll('#rows .row').forEach(setPrice));
document.getElementById('addRow').addEventListener('click',addRow);
document.querySelectorAll('form .calc').forEach(el=>el.addEventListener('input',calc));
document.getElementById('hasExchange').addEventListener('change',e=>{document.getElementById('exchangeBox').hidden=!e.target.checked;calc()});
addRow();
</script>
@endsection
