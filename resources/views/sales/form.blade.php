@extends('layouts.app') @section('title','POS Sale') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">POS Sale</h2><p class="form-sub">Walk-in ya customer select karen, product search karke add karen — total khud ban jayega, stock auto kam hoga.</p></div><div class="form-actions"><a href="{{ route('sales.index') }}" class="btn-cancel-red">Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Sale</button></div></div>

<form method="POST" enctype="multipart/form-data" action="{{ route('sales.store') }}" id="mainForm" class="pos-shell">@csrf
{{-- Design 2 Two Column Pro: left Products + Exchange, right navy Payment panel --}}
<section class="pos-left">
<div class="pos-search-wrap"><label class="label">Product Search</label>
<div class="product-combo"><input id="productSearch" class="input product-search" autocomplete="off" placeholder="Product naam / brand / SKU likhen, list se select karen..."><div class="product-list" hidden></div></div></div>
<div class="form-items overflow-x-auto rounded-xl border border-slate-200"><table class="w-full pos-table"><thead><tr><th class="th w-16">Image</th><th class="th">Product *</th><th class="th w-24">Qty *</th><th class="th w-36">Unit Price *</th><th class="th w-36">Total</th><th class="th w-14"></th></tr></thead><tbody id="rows"></tbody></table></div>
<button type="button" id="addRow" class="btn-light btn-sm" style="justify-self:start"><x-btn-icon name="plus"/> Add Product</button>

<div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3">
<label class="flex items-center gap-2 font-bold text-[#071f4d]"><input type="checkbox" name="has_exchange" id="hasExchange" value="1" @checked(old('has_exchange')) class="h-4 w-4 accent-emerald-600"> Old Battery Exchange — customer purani battery de raha hai</label>
<div id="exchangeBox" class="mt-3 space-y-3" @if(!old('has_exchange')) hidden @endif>
<div class="grid gap-3 sm:grid-cols-4"><div><label class="label">Old Battery Brand</label><input name="exchange_brand" value="{{ old('exchange_brand') }}" class="input" placeholder="Osaka / Phoenix / AGS"></div>
<div><label class="label">Model</label><input name="exchange_model" value="{{ old('exchange_model') }}" class="input"></div>
<div><label class="label">Condition</label><select name="exchange_condition" class="input">@foreach(['Good','Used','Weak','Dead','Damaged'] as $c)<option @selected(old('exchange_condition','Used')===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Plates</label><input name="exchange_plates" value="{{ old('exchange_plates') }}" class="input" placeholder="13 Plates"></div></div>
<div class="grid gap-3 sm:grid-cols-4"><div><label class="label">Weight (kg)</label><input type="number" step="0.01" min="0" name="exchange_weight" value="{{ old('exchange_weight') }}" class="input"></div>
<div><label class="label">Old Battery Qty</label><input type="number" min="1" name="exchange_quantity" value="{{ old('exchange_quantity',1) }}" class="input"></div>
<div><label class="label">Exchange Value (Rs) *</label><input type="number" step="0.01" min="0" name="exchange_value" id="exchangeValue" value="{{ old('exchange_value',0) }}" class="input calc"></div>
<div><label class="label">Old Battery Image</label><input type="file" name="exchange_image" id="exchangeImage" accept="image/*" class="input"></div></div>
<p class="text-sm font-semibold text-emerald-800">Misal: nayi battery Rs 25,000 − old battery Rs 5,000 = customer payable Rs 20,000. Old battery alag stock mein add ho jayegi.</p>
</div></div>
</section>

<aside class="pos-pay">
<div><label class="label">Customer</label><select name="customer_id" class="input"><option value="">Walk-in Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }} — Balance Rs {{ number_format($c->balance()) }}</option>@endforeach</select></div>
<div><label class="label">Price Type *</label><select name="price_type" id="priceType" class="input"><option value="retail" @selected(old('price_type','retail')==='retail')>Retail Price</option><option value="wholesale" @selected(old('price_type')==='wholesale')>Wholesale Price</option></select></div>
<div><label class="label">Sale Date *</label><input type="date" name="sale_date" value="{{ old('sale_date',now()->toDateString()) }}" class="input" required></div>
<div class="pos-pay-big"><label class="label">Discount (Rs)</label><input type="number" step="0.01" min="0" name="discount" id="discount" value="{{ old('discount',0) }}" class="input calc"></div>
<div class="pos-pay-big"><label class="label">Paid Amount (Rs)</label><input type="number" step="0.01" min="0" name="paid_amount" id="paid" value="{{ old('paid_amount',0) }}" class="input calc"></div>
<div class="pos-pay-big"><label class="label">Payment Method</label><select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option @selected(old('payment_method')===$m)>{{ $m }}</option>@endforeach</select></div>
<div><label class="label">Note</label><input name="note" value="{{ old('note') }}" class="input"></div>
<div class="pos-totals">
<div class="pos-total-row"><span>Subtotal</span><span id="subtotal">Rs 0</span></div>
<div class="pos-total-row"><span>Old Battery Exchange</span><span id="exchangeShow" class="pos-green">Rs 0</span></div>
<div class="pos-total-row pos-total-main"><span>Payable Total</span><span id="grand">Rs 0</span></div>
<div class="pos-total-row"><span>Paid</span><span id="paidShow" class="pos-green">Rs 0</span></div>
<div class="pos-total-row pos-total-main"><span>Remaining</span><span id="remaining" class="pos-red">Rs 0</span></div>
</div>
</aside>
</form></div>
<template id="rowTpl"><tr class="row"><td class="td"><img class="thumb hidden h-10 w-10 rounded-lg object-cover" alt=""><span class="thumbEmpty flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><x-btn-icon name="photo"/></span></td>
<td class="td"><div class="product-combo"><input class="input product-search" autocomplete="off" placeholder="Product search / choose karen" required><input type="hidden" class="product-id"><div class="product-list" hidden></div></div></td>
<td class="td"><input type="number" min="1" value="1" class="input qty calc" required></td><td class="td"><input type="number" step="0.01" min="0" value="0" class="input price calc" required></td><td class="td font-extrabold line">Rs 0</td><td class="td"><button type="button" class="icon-btn danger remove" title="Remove"><x-btn-icon name="trash"/></button></td></tr></template>
<script>
@php $productsJson = $products->map(fn($p)=>['id'=>$p->id,'name'=>$p->name,'brand'=>$p->brand?->name ?? '','sku'=>$p->sku,'stock'=>$p->current_stock,'retail'=>$p->retail_price,'wholesale'=>$p->wholesale_price ?: $p->retail_price,'image'=>$p->imageUrl()])->values(); @endphp
const PRODUCTS=@json($productsJson);
const rows=document.getElementById('rows'),tpl=document.getElementById('rowTpl');let n=0;
const fmt=v=>'Rs '+Math.round(v).toLocaleString('en-PK');
const label=p=>p.name+(p.brand?' — '+p.brand:'')+' (Stock: '+p.stock+')';
const matches=q=>{q=q.trim().toLowerCase();return PRODUCTS.filter(p=>!q||(p.name+' '+p.brand+' '+(p.sku||'')).toLowerCase().includes(q))};
function calc(){let sub=0;document.querySelectorAll('#rows .row').forEach(r=>{const t=(+r.querySelector('.qty').value||0)*(+r.querySelector('.price').value||0);r.querySelector('.line').textContent=fmt(t);sub+=t});
const exch=document.getElementById('hasExchange').checked?(+document.getElementById('exchangeValue').value||0):0;
const grand=sub-(+document.getElementById('discount').value||0)-exch,paid=+document.getElementById('paid').value||0;
subtotal.textContent=fmt(sub);exchangeShow.textContent='− '+fmt(exch);document.getElementById('grand').textContent=fmt(grand);paidShow.textContent=fmt(paid);remaining.textContent=fmt(grand-paid)}
function setProduct(r,p){r.dataset.retail=p.retail;r.dataset.wholesale=p.wholesale;
r.querySelector('.product-id').value=p.id;r.querySelector('.product-search').value=label(p);
r.querySelector('.price').value=p[document.getElementById('priceType').value]||0;
const img=r.querySelector('.thumb'),empty=r.querySelector('.thumbEmpty');
if(p.image){img.src=p.image;img.classList.remove('hidden');empty.classList.add('hidden')}else{img.classList.add('hidden');empty.classList.remove('hidden')}calc()}
/* Searchable product dropdown: type karen, list ayegi, Enter/click se select */
function combo(input,onPick){
 const list=input.parentElement.querySelector('.product-list');let hi=0,items=[];
 function render(){items=matches(input.dataset.picked===input.value?'':input.value);hi=Math.min(hi,Math.max(items.length-1,0));
  list.innerHTML=items.length?items.map((p,i)=>'<button type="button" class="product-item'+(i===hi?' active':'')+'" data-i="'+i+'"><span>'+label(p)+'</span><b>'+fmt(p[document.getElementById('priceType').value]||0)+'</b></button>').join(''):'<div class="product-none">Product nahi mila</div>';
  list.hidden=false;
  list.querySelectorAll('.product-item').forEach(b=>b.addEventListener('mousedown',e=>{e.preventDefault();pick(items[+b.dataset.i])}))}
 function pick(p){if(!p)return;list.hidden=true;input.dataset.picked=label(p);onPick(p)}
 input.addEventListener('focus',render);
 input.addEventListener('input',()=>{delete input.dataset.picked;hi=0;render()});
 input.addEventListener('blur',()=>setTimeout(()=>list.hidden=true,150));
 input.addEventListener('keydown',e=>{
  if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();hi=Math.max(0,Math.min(items.length-1,hi+(e.key==='ArrowDown'?1:-1)));render()}
  else if(e.key==='Enter'&&!list.hidden&&items.length){e.preventDefault();e.stopPropagation();pick(items[hi]);
   const row=input.closest('.row');const next=row?row.querySelector('.qty'):document.querySelector('#rows .row:last-child .qty');
   if(next){next.focus();next.select()}}
  else if(e.key==='Escape'){list.hidden=true}});
 return{pick};
}
function addRow(focus){const r=tpl.content.firstElementChild.cloneNode(true);const i=n++;
r.querySelector('.product-id').name=`items[${i}][product_id]`;r.querySelector('.qty').name=`items[${i}][quantity]`;r.querySelector('.price').name=`items[${i}][unit_price]`;
const search=r.querySelector('.product-search');
combo(search,p=>setProduct(r,p));
search.addEventListener('input',()=>{if(search.dataset.picked!==search.value)r.querySelector('.product-id').value=''});
r.querySelector('.remove').addEventListener('click',()=>{if(rows.children.length>1)r.remove();calc()});
r.querySelectorAll('.calc').forEach(el=>el.addEventListener('input',calc));rows.appendChild(r);calc();
if(focus)search.focus();return r}
/* Upar wali Product Search: select karte hi row mein product add ho jayega */
combo(document.getElementById('productSearch'),p=>{
 let r=[...rows.children].find(x=>!x.querySelector('.product-id').value)||addRow(false);
 setProduct(r,p);document.getElementById('productSearch').value='';delete document.getElementById('productSearch').dataset.picked;
 const q=r.querySelector('.qty');q.focus();q.select()});
document.getElementById('priceType').addEventListener('change',e=>{document.querySelectorAll('#rows .row').forEach(r=>{if(r.querySelector('.product-id').value)r.querySelector('.price').value=r.dataset[e.target.value]||0});calc()});
document.getElementById('addRow').addEventListener('click',()=>addRow(true));
document.querySelectorAll('form .calc').forEach(el=>el.addEventListener('input',calc));
const hasExchange=document.getElementById('hasExchange');
hasExchange.addEventListener('change',e=>{document.getElementById('exchangeBox').hidden=!e.target.checked;calc()});
/* Enter har field par: checkbox/file par bhi next field (global script baaki fields sambhalta hai) */
hasExchange.addEventListener('keydown',e=>{if(e.key!=='Enter')return;e.preventDefault();e.stopPropagation();
 hasExchange.checked=!hasExchange.checked;hasExchange.dispatchEvent(new Event('change'));
 (hasExchange.checked?document.querySelector('[name=exchange_brand]'):document.getElementById('discount')).focus()});
document.getElementById('exchangeImage').addEventListener('keydown',e=>{if(e.key!=='Enter')return;e.preventDefault();e.stopPropagation();document.querySelector('.pos-pay select[name=customer_id]').focus()});
addRow(false);
</script>
@endsection
