@extends('layouts.app') @section('title','New Purchase') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">New Purchase</h2><p class="form-sub">Product choose karen, quantity aur price likhen — total khud ban jayega, stock auto add hoga.</p></div><div class="form-actions"><a href="{{ route('purchases.index') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Purchase</button></div></div>

@if($suppliers->isEmpty())<div class="form-span-all rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Pehle supplier banayen. <a class="underline" href="{{ route('suppliers.create') }}">Add Supplier</a></div>@endif
@if($products->isEmpty())<div class="form-span-all rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Pehle product banayen. <a class="underline" href="{{ route('products.create') }}">Add Product</a></div>@endif
<form method="POST" action="{{ route('purchases.store') }}" id="mainForm" class="form-card form-grid form-cols-3">@csrf
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Supplier *</label><select name="supplier_id" class="input" required><option value="">Supplier choose karen</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>{{ $s->name }} — Balance Rs {{ number_format($s->balance()) }}</option>@endforeach</select></div>
<div><label class="label">Invoice No</label><input name="invoice_no" value="{{ old('invoice_no') }}" class="input" placeholder="Supplier invoice number"></div>
<div><label class="label">Purchase Date *</label><input type="date" name="purchase_date" value="{{ old('purchase_date',now()->toDateString()) }}" class="input" required></div></div>
<div class="form-span-all form-items overflow-x-auto rounded-xl border border-slate-200"><table class="w-full"><thead class="bg-slate-50"><tr><th class="th">Product *</th><th class="th w-28">Qty *</th><th class="th w-40">Unit Price *</th><th class="th w-40">Total</th><th class="th w-14"></th></tr></thead><tbody id="rows"></tbody></table></div>
<button type="button" id="addRow" class="btn-light btn-sm form-span-all" style="justify-self:start"><x-btn-icon name="plus"/> Add Product</button>
<div class="grid gap-4 sm:grid-cols-4"><div><label class="label">Discount (Rs)</label><input type="number" step="0.01" min="0" name="discount" id="discount" value="{{ old('discount',0) }}" class="input calc"></div>
<div><label class="label">Other Charges (Rs)</label><input type="number" step="0.01" min="0" name="other_charges" id="charges" value="{{ old('other_charges',0) }}" class="input calc"></div>
<div><label class="label">Paid Amount (Rs)</label><input type="number" step="0.01" min="0" name="paid_amount" id="paid" value="{{ old('paid_amount',0) }}" class="input calc"></div>
<div><label class="label">Payment Method</label><select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option @selected(old('payment_method')===$m)>{{ $m }}</option>@endforeach</select></div></div>
<div class="form-span-all"><label class="label">Note</label><input name="note" value="{{ old('note') }}" class="input"></div>
<div class="form-span-all form-totals grid gap-3 rounded-xl bg-slate-50 p-4 text-center sm:grid-cols-4"><div><p class="text-sm font-semibold text-slate-500">Subtotal</p><p id="subtotal" class="text-lg font-extrabold text-[#071f4d]">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Grand Total</p><p id="grand" class="text-lg font-extrabold text-[#071f4d]">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Paid</p><p id="paidShow" class="text-lg font-extrabold text-emerald-700">Rs 0</p></div><div><p class="text-sm font-semibold text-slate-500">Remaining</p><p id="remaining" class="text-lg font-extrabold text-red-600">Rs 0</p></div></div>
</form></div>
<template id="rowTpl"><tr class="row"><td class="td"><select class="input product" required><option value="">Product choose karen</option>@foreach($products as $p)<option value="{{ $p->id }}" data-price="{{ $p->purchase_price }}">{{ $p->name }}{{ $p->brand?' — '.$p->brand->name:'' }} (Stock: {{ $p->current_stock }})</option>@endforeach</select></td><td class="td"><input type="number" min="1" value="1" class="input qty calc" required></td><td class="td"><input type="number" step="0.01" min="0" value="0" class="input price calc" required></td><td class="td font-bold line">Rs 0</td><td class="td"><button type="button" class="icon-btn danger remove" title="Remove"><x-btn-icon name="trash"/></button></td></tr></template>
<script>
const rows=document.getElementById('rows'),tpl=document.getElementById('rowTpl');let n=0;
const fmt=v=>'Rs '+Math.round(v).toLocaleString('en-PK');
function calc(){let sub=0;document.querySelectorAll('#rows .row').forEach(r=>{const t=(+r.querySelector('.qty').value||0)*(+r.querySelector('.price').value||0);r.querySelector('.line').textContent=fmt(t);sub+=t});
const grand=sub-(+document.getElementById('discount').value||0)+(+document.getElementById('charges').value||0),paid=+document.getElementById('paid').value||0;
subtotal.textContent=fmt(sub);document.getElementById('grand').textContent=fmt(grand);paidShow.textContent=fmt(paid);remaining.textContent=fmt(grand-paid)}
function addRow(){const r=tpl.content.firstElementChild.cloneNode(true);const i=n++;
r.querySelector('.product').name=`items[${i}][product_id]`;r.querySelector('.qty').name=`items[${i}][quantity]`;r.querySelector('.price').name=`items[${i}][unit_price]`;
r.querySelector('.product').addEventListener('change',e=>{r.querySelector('.price').value=e.target.selectedOptions[0]?.dataset.price||0;calc()});
r.querySelector('.remove').addEventListener('click',()=>{if(rows.children.length>1)r.remove();calc()});
r.querySelectorAll('.calc').forEach(el=>el.addEventListener('input',calc));rows.appendChild(r);calc()}
document.getElementById('addRow').addEventListener('click',addRow);
document.querySelectorAll('form .calc').forEach(el=>el.addEventListener('input',calc));addRow();
</script>
@endsection
