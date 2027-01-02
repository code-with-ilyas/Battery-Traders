@extends('layouts.app') @section('title','POS Sale') @section('content')
{{-- POS Style 1 Classic Navy Header: 3 cards — Cart, Payments, Subtotal (same-to-same design image) --}}
<form method="POST" enctype="multipart/form-data" action="{{ route('sales.store') }}" id="mainForm" class="pos-3cards">@csrf
<style>
.product-combo{position:relative}
.pos3-chev{cursor:pointer}
.product-list{position:absolute;left:0;right:0;top:calc(100% + 4px);z-index:60;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 18px 40px rgba(15,23,42,.22);max-height:360px;overflow:hidden;padding:0;display:flex;flex-direction:column}
.product-search{cursor:pointer}
.product-list-search{margin:8px 8px 4px;padding:9px 11px;border:1px solid #cbd5e1;border-radius:9px;font-size:14px;font-weight:600;outline:none}
.product-list-search:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.18)}
.product-items{overflow-y:auto;padding:6px}
.product-list[hidden]{display:none}
.product-item{display:flex;justify-content:space-between;gap:12px;width:100%;text-align:left;padding:10px 12px;border:0;border-radius:8px;background:#fff;cursor:pointer;font:inherit}
.product-item:hover,.product-item.active{background:#ecfdf5}
.product-none{padding:10px 12px;color:#64748b}
.pos3-actions{display:flex;flex-wrap:wrap;gap:8px}
.pos3-actions>*{flex:1 1 30%;min-width:max-content;white-space:nowrap;display:inline-flex;align-items:center;justify-content:center;gap:6px;box-sizing:border-box}
.pos-cancel svg{width:16px;height:16px;flex:none}
.pos3-actions{position:relative;z-index:5}.pos-cancel{cursor:pointer;pointer-events:auto}
.stock-popup{position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:16px}
.stock-popup[hidden]{display:none}
.stock-popup-card{background:#fff;border-radius:16px;max-width:420px;width:100%;padding:22px;text-align:center;box-shadow:0 24px 60px rgba(15,23,42,.35)}
.stock-popup-card h3{margin:0 0 8px;font-size:18px;color:#b91c1c}
.stock-popup-card p{margin:0 0 16px;font-weight:600;color:#334155}
.pos-3cards{gap:10px}
.pos-3cards .pos3-head{padding:8px 14px}
.pos-3cards .pos3-head h2{font-size:16.5px}
.pos-3cards .pos3-body{padding:9px 12px;gap:7px}
.pos-3cards .pos3-search .input{height:38px;padding:8px 34px 8px 12px;font-size:14px}
.pos-3cards .pos-table thead th{padding:6px 10px;font-size:12.5px}
.pos-3cards .pos-cart .td{padding:3px 10px}
.pos-3cards .pos-cart .qty{padding:3px 5px;font-size:14px}
.pos-3cards .pos-cart .price{padding:3px 2px;font-size:14px}
.pos-3cards .pos3-paybody{gap:9px}
.pos-3cards .pos3-paybody .input{height:39px;padding:7px 10px;font-size:14px}
.pos-3cards .pos3-money{height:39px;padding:0 10px}
.pos-3cards .pos3-exchange-grid{gap:8px}
.pos-3cards .pos3-exchange-grid .input{height:36px;padding:6px 9px;font-size:13.5px}
.pos-3cards .pos-totalsbar>div{padding:8px 2px}
.pos-3cards .pos3-actions{gap:6px}
</style>
<div id="stockPopup" class="stock-popup" hidden role="alertdialog" aria-modal="true" aria-labelledby="stockPopupTitle"><div class="stock-popup-card"><h3 id="stockPopupTitle">Stock Zero Hai</h3><p id="stockPopupMsg"></p><button type="button" id="stockPopupOk" class="btn-primary">Theek Hai</button></div></div>
<section class="pos3-card pos3-cartcard">
<div class="pos3-head"><h2>POS Sale — Cart</h2></div>
<div class="pos3-body">
<div class="product-combo pos3-search"><input id="productSearch" class="input product-search" autocomplete="off" readonly aria-label="Product Select" placeholder="Product select karen"><span class="pos3-chev">⌄</span><div class="product-list" hidden></div></div>

<div class="pos-cart pos3-cartwrap"><table class="w-full pos-table"><thead><tr><th class="th w-12">S.No</th><th class="th w-16">Image</th><th class="th">Product</th><th class="th w-24">Qty</th><th class="th w-36">Unit Price</th><th class="th w-36">Total</th><th class="th w-12"></th></tr></thead><tbody id="rows"></tbody></table></div>

<div class="pos3-exchange">
<div class="pos3-exchange-head"><button type="button" id="exchangeToggle" class="pos3-exchange-toggle" aria-expanded="{{ old('has_exchange') ? 'true' : 'false' }}" aria-controls="exchangeBox"><h3>Old Battery Exchange</h3><span class="pos3-exchange-hint">click karen, open hoga</span><span class="pos3-exchange-chev" aria-hidden="true">⌄</span></button><label class="pos3-exchange-check"><input type="checkbox" name="has_exchange" id="hasExchange" value="1" @checked(old('has_exchange')) class="h-4 w-4 accent-emerald-600"> Customer purani battery de raha hai</label></div>
<div id="exchangeBox" class="pos3-exchange-grid" @if(!old('has_exchange')) hidden @endif>
<div><label class="label">Brand</label><input name="exchange_brand" value="{{ old('exchange_brand') }}" class="input" placeholder="Pronix"></div>
<div><label class="label">Model</label><input name="exchange_model" value="{{ old('exchange_model') }}" class="input" placeholder="65Ah"></div>
<div><label class="label">Condition</label><select name="exchange_condition" class="input">@foreach(['Good','Used','Weak','Dead','Damaged'] as $c)<option @selected(old('exchange_condition','Used')===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Plates</label><input name="exchange_plates" value="{{ old('exchange_plates') }}" class="input" placeholder="11"></div>
<div><label class="label">Weight</label><input type="number" step="0.01" min="0" name="exchange_weight" value="{{ old('exchange_weight') }}" class="input" placeholder="18 kg"></div>
<div><label class="label">Qty</label><input type="number" min="1" name="exchange_quantity" value="{{ old('exchange_quantity',1) }}" class="input"></div>
<div><label class="label">Exchange Value</label><div class="pos3-money"><span>Rs</span><input type="number" step="0.01" min="0" name="exchange_value" id="exchangeValue" value="{{ old('exchange_value',0) }}" class="input calc"></div></div>
<div><label class="label">Image</label><input type="file" name="exchange_image" id="exchangeImage" accept="image/*" class="input"></div>
</div></div>
</div>
</section>

<aside class="pos3-card pos3-paycard">
<div class="pos3-head"><h2>Payments</h2></div>
<div class="pos3-body pos3-paybody">
<div><label class="label">Customer</label><select name="customer_id" id="customerSelect" class="input"><option value="" @selected(!old('customer_id'))>Walk-in Customer — Previous Balance (Baqaya) Rs 0</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }} — Previous Balance (Baqaya) Rs {{ number_format($c->balance()) }}</option>@endforeach</select></div>
<div><label class="label">Price Type</label><select name="price_type" id="priceType" class="input"><option value="retail" @selected(old('price_type','retail')==='retail')>Retail</option><option value="wholesale" @selected(old('price_type')==='wholesale')>Wholesale</option></select></div>
<div><label class="label">Sale Date</label><input type="date" name="sale_date" value="{{ old('sale_date',now()->toDateString()) }}" class="input" required></div>
<div class="pos-pay-big"><label class="label">Discount</label><div class="pos3-money"><span>Rs</span><input type="number" step="0.01" min="0" name="discount" id="discount" value="{{ old('discount',0) }}" class="input calc"></div></div>
<div class="pos-pay-big"><label class="label">Paid Amount</label><div class="pos3-money"><span>Rs</span><input type="number" step="0.01" min="0" name="paid_amount" id="paid" value="{{ old('paid_amount',0) }}" class="input calc"></div></div>
<div class="pos-pay-big"><label class="label">Payment Method</label><select name="payment_method" class="input">@foreach(['Cash','Bank','JazzCash','Easypaisa','Other'] as $m)<option @selected(old('payment_method')===$m)>{{ $m }}</option>@endforeach</select></div>
<div><label class="label">Note</label><input name="note" value="{{ old('note') }}" class="input" placeholder="—"></div>
</div>
</aside>

<aside class="pos3-card pos3-totalcard">
<div class="pos3-head"><h2>Subtotal</h2></div>
<div class="pos3-body pos3-totalbody">
<div class="pos-totalsbar">
<div><span>Subtotal</span><b id="subtotal">Rs 0</b></div>
<div><span>Old Battery Exchange</span><b id="exchangeShow">− Rs 0</b></div>
<div class="pos3-payable"><span>Payable Total</span><b id="grand">Rs 0</b></div>
<div><span>Paid</span><b id="paidShow">Rs 0</b></div>
<div class="pos3-remaining"><span id="remainingLabel">Remaining</span><b id="remaining">Rs 0</b></div>
</div>
<div class="pos3-actions"><button type="button" id="posCancel" onclick="return posCancelSale(event)" class="btn-cancel-red pos-cancel"><x-btn-icon name="trash"/> Cancel</button><button type="submit" name="action" value="save" class="btn-light pos-save">Save</button><button type="submit" name="action" value="save_print" class="btn-primary pos-save">Save + Print</button></div>
</div>
</aside>
</form>
<template id="rowTpl"><tr class="row"><td class="td sno font-extrabold">1</td><td class="td"><img class="thumb hidden h-7 w-7 rounded-lg object-cover" alt=""><span class="thumbEmpty flex h-7 w-7 items-center justify-center rounded-lg pos3-thumbempty"><x-btn-icon name="photo"/></span></td>
<td class="td"><div class="product-combo"><input class="input product-search" autocomplete="off" readonly placeholder="Product select karen" required><input type="hidden" class="product-id"><div class="product-list" hidden></div></div><div class="product-sub"></div></td>
<td class="td"><input type="number" min="1" value="1" class="input qty calc" required></td><td class="td"><input type="number" step="0.01" min="0" value="0" class="input price calc" required></td><td class="td font-extrabold line">Rs 0</td><td class="td"><button type="button" class="icon-btn danger remove" title="Remove"><x-btn-icon name="trash"/></button></td></tr></template>
<script>
/* Cancel alag script mein hai taake main POS script kahin ruk bhi jaye to Cancel phir bhi chale */
window.posCancelSale=function(e){if(e){e.preventDefault();e.stopPropagation()}
 var rows=document.getElementById('rows');if(rows)rows.innerHTML='';
 document.querySelectorAll('.product-list').forEach(function(l){l.hidden=true});
 var ps=document.getElementById('productSearch');if(ps){ps.value='';delete ps.dataset.picked}
 var cs=document.getElementById('customerSelect');if(cs)cs.value='';
 var pt=document.getElementById('priceType');if(pt)pt.value='retail';
 var d=document.getElementById('discount');if(d)d.value=0;
 var paid=document.getElementById('paid');if(paid)paid.value=0;
 var pm=document.querySelector('select[name=payment_method]');if(pm)pm.value='Cash';
 var note=document.querySelector('input[name=note]');if(note)note.value='';
 var hx=document.getElementById('hasExchange');if(hx)hx.checked=false;
 var eb=document.getElementById('exchangeBox');if(eb)eb.hidden=true;
 var et=document.getElementById('exchangeToggle');if(et)et.setAttribute('aria-expanded','false');
 document.querySelectorAll('#exchangeBox input').forEach(function(el){el.value=el.name==='exchange_quantity'?1:el.name==='exchange_value'?0:''});
 var cond=document.querySelector('select[name=exchange_condition]');if(cond)cond.value='Used';
 ['subtotal','grand','paidShow','remaining'].forEach(function(id){var el=document.getElementById(id);if(el)el.textContent='Rs 0'});
 var ex=document.getElementById('exchangeShow');if(ex)ex.textContent='\u2212 Rs 0';
 var rl=document.getElementById('remainingLabel');if(rl)rl.textContent='Remaining';
 if(window.__posResetPaid)window.__posResetPaid();
 if(window.__posCalc)window.__posCalc();
 if(window.__posFocusProduct)window.__posFocusProduct();else if(ps)ps.focus();
 return false};
</script>
<script>
@php $productsJson = $products->map(fn($p)=>['id'=>$p->id,'name'=>$p->name,'brand'=>$p->brand?->name ?? '','category'=>$p->category?->name ?? '','sku'=>$p->sku,'stock'=>$p->current_stock,'retail'=>$p->retail_price,'wholesale'=>$p->wholesale_price ?: $p->retail_price,'image'=>$p->imageUrl()])->values(); @endphp
const PRODUCTS=@json($productsJson);
const rows=document.getElementById('rows'),tpl=document.getElementById('rowTpl');let n=0;
const fmt=v=>'Rs '+Math.round(v).toLocaleString('en-PK');
const label=p=>p.name+(p.brand?' — '+p.brand:'')+' (Stock: '+p.stock+')';
function stockPopup(msg){document.getElementById('stockPopupMsg').textContent=msg;const pop=document.getElementById('stockPopup');pop.hidden=false;document.getElementById('stockPopupOk').focus()}
document.getElementById('stockPopupOk').addEventListener('click',()=>{document.getElementById('stockPopup').hidden=true;document.getElementById('productSearch').focus()});
function cartQty(productId,excludeRow){let q=0;document.querySelectorAll('#rows .row').forEach(r=>{if(r!==excludeRow&&+r.querySelector('.product-id').value===productId)q+=+r.querySelector('.qty').value||0});return q}
function stockGuard(p,excludeRow){if(!p||p.stock<=0){stockPopup((p?p.name:'Product')+' ki quantity zero hai, barah-e-meharbani ye add nahi kar sakte.');return false}
 if(cartQty(p.id,excludeRow)+1>p.stock){stockPopup(p.name+' ka stock sirf '+p.stock+' hai, is se zyada add nahi kar sakte.');return false}return true}
const matches=q=>{q=q.trim().toLowerCase();return PRODUCTS.filter(p=>!q||(p.name+' '+p.brand+' '+(p.sku||'')).toLowerCase().includes(q))};
/* Walk-in default: Paid Amount auto full Payable Total, Remaining zero, Udhar message upfront nahi.
   Cashier khud Paid badle (zyada = Change, kam = Save par rok) to manual amount overwrite nahi hota.
   Named customer par udhar allowed hai, wahan auto-full nahi lagta. */
const customerSelect=document.getElementById('customerSelect'),paidInput=document.getElementById('paid');
let paidManual=false,lastGrand=0;
const isWalkin=()=>!customerSelect.value;
paidInput.addEventListener('input',()=>{paidManual=Math.abs((+paidInput.value||0)-lastGrand)>0.001});
customerSelect.addEventListener('change',()=>{paidManual=!isWalkin();calc()});
function calc(){let sub=0;document.querySelectorAll('#rows .row').forEach((r,i)=>{r.querySelector('.sno').textContent=i+1;const t=(+r.querySelector('.qty').value||0)*(+r.querySelector('.price').value||0);r.querySelector('.line').textContent=fmt(t);sub+=t});
const exch=document.getElementById('hasExchange').checked?(+document.getElementById('exchangeValue').value||0):0;
const grand=sub-(+document.getElementById('discount').value||0)-exch;lastGrand=grand;
if(isWalkin()&&!paidManual)paidInput.value=Math.max(Math.round(grand*100)/100,0);
const paid=+paidInput.value||0;
subtotal.textContent=fmt(sub);exchangeShow.textContent='− '+fmt(exch);document.getElementById('grand').textContent=fmt(grand);paidShow.textContent=fmt(paid);
document.getElementById('remainingLabel').textContent=paid>grand+0.001?'Change':'Remaining';
remaining.textContent=fmt(Math.abs(grand-paid))}
function setProduct(r,p){r.dataset.retail=p.retail;r.dataset.wholesale=p.wholesale;
r.querySelector('.product-id').value=p.id;r.querySelector('.product-search').value=label(p);
r.querySelector('.price').value=p[document.getElementById('priceType').value]||0;
const sub=r.querySelector('.product-sub');if(sub)sub.textContent=[p.brand,p.category].filter(Boolean).join(' · ');
const img=r.querySelector('.thumb'),empty=r.querySelector('.thumbEmpty');
if(p.image){img.src=p.image;img.classList.remove('hidden');empty.classList.add('hidden')}else{img.classList.add('hidden');empty.classList.remove('hidden')}calc()}
/* Product dropdown sirf select: field editable nahi, search list ke andar */
function combo(input,onPick){
 const list=input.parentElement.querySelector('.product-list');let hi=0,items=[],suppressOpen=false;
 const search=document.createElement('input');search.type='text';search.className='product-list-search';search.placeholder='Search karen...';search.autocomplete='off';search.setAttribute('aria-label','Product Search');
 const itemsBox=document.createElement('div');itemsBox.className='product-items';
 list.appendChild(search);list.appendChild(itemsBox);
 function render(){items=matches(search.value);hi=Math.min(hi,Math.max(items.length-1,0));
  itemsBox.innerHTML=items.length?items.map((p,i)=>'<button type="button" class="product-item'+(i===hi?' active':'')+'" data-i="'+i+'"><span>'+label(p)+'</span><b>'+fmt(p[document.getElementById('priceType').value]||0)+'</b></button>').join(''):'<div class="product-none">Product nahi mila</div>';
  list.hidden=false;
  itemsBox.querySelectorAll('.product-item').forEach(b=>b.addEventListener('mousedown',e=>{e.preventDefault();pick(items[+b.dataset.i])}))}
 function open(){search.value='';hi=0;render();search.focus()}
 function close(){list.hidden=true}
 function pick(p){if(!p)return;close();if(!stockGuard(p,input.closest('.row')))return;input.dataset.picked=label(p);onPick(p)}
 input.addEventListener('focus',()=>{if(!suppressOpen)open()});
 input.addEventListener('click',()=>{if(list.hidden)open()});
 const chev=input.parentElement.querySelector('.pos3-chev');if(chev)chev.addEventListener('mousedown',e=>{e.preventDefault();open()});
 search.addEventListener('input',()=>{hi=0;render()});
 search.addEventListener('blur',()=>setTimeout(()=>{if(!list.contains(document.activeElement))close()},150));
 search.addEventListener('keydown',e=>{
  if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();hi=Math.max(0,Math.min(items.length-1,hi+(e.key==='ArrowDown'?1:-1)));render()}
  else if(e.key==='Enter'&&!list.hidden&&items.length){e.preventDefault();e.stopPropagation();pick(items[hi]);
   const row=input.closest('.row');const next=row?row.querySelector('.qty'):document.querySelector('#rows .row:last-child .qty');
   if(next){next.focus();next.select()}}
  else if(e.key==='Escape'){close();suppressOpen=true;input.focus();setTimeout(()=>suppressOpen=false,0)}});
 input.addEventListener('keydown',e=>{if(e.key==='ArrowDown'||e.key===' '){e.preventDefault();open()}});
 return{pick,close,focusField(){suppressOpen=true;input.focus();setTimeout(()=>suppressOpen=false,0)}};
}
function addRow(focus){const r=tpl.content.firstElementChild.cloneNode(true);const i=n++;
r.querySelector('.product-id').name=`items[${i}][product_id]`;r.querySelector('.qty').name=`items[${i}][quantity]`;r.querySelector('.price').name=`items[${i}][unit_price]`;
const search=r.querySelector('.product-search');
combo(search,p=>setProduct(r,p));
r.querySelector('.remove').addEventListener('click',()=>{r.remove();calc()});
r.querySelectorAll('.calc').forEach(el=>el.addEventListener('input',calc));
r.querySelector('.qty').addEventListener('change',()=>{const pid=+r.querySelector('.product-id').value;const p=PRODUCTS.find(x=>x.id===pid);if(!p)return;
 const allowed=p.stock-cartQty(p.id,r);if((+r.querySelector('.qty').value||0)>allowed){stockPopup(p.stock<=0?p.name+' ki quantity zero hai, barah-e-meharbani ye add nahi kar sakte.':p.name+' ka stock sirf '+p.stock+' hai, is se zyada add nahi kar sakte.');r.querySelector('.qty').value=Math.max(allowed,1);calc()}});
rows.appendChild(r);calc();
if(focus)search.focus();return r}
/* Upar wali Product Search: select karte hi row mein product add ho jayega */
const topCombo=combo(document.getElementById('productSearch'),p=>{
 let r=addRow(false);
 setProduct(r,p);document.getElementById('productSearch').value='';delete document.getElementById('productSearch').dataset.picked;
 const q=r.querySelector('.qty');q.focus();q.select()});
document.getElementById('priceType').addEventListener('change',e=>{document.querySelectorAll('#rows .row').forEach(r=>{if(r.querySelector('.product-id').value)r.querySelector('.price').value=r.dataset[e.target.value]||0});calc()});
document.querySelectorAll('form .calc').forEach(el=>el.addEventListener('input',calc));
const hasExchange=document.getElementById('hasExchange');
const exchangeBox=document.getElementById('exchangeBox'),exchangeToggle=document.getElementById('exchangeToggle');
function setExchangeOpen(open){exchangeBox.hidden=!open;exchangeToggle.setAttribute('aria-expanded',open?'true':'false')}
exchangeToggle.addEventListener('click',()=>setExchangeOpen(exchangeBox.hidden));
hasExchange.addEventListener('change',()=>{if(hasExchange.checked)setExchangeOpen(true);calc()});
document.querySelectorAll('#exchangeBox input,#exchangeBox select').forEach(el=>el.addEventListener('input',()=>{hasExchange.checked=true;calc()}));
/* Enter har field par: checkbox/file par bhi next field (global script baaki fields sambhalta hai) */
hasExchange.addEventListener('keydown',e=>{if(e.key!=='Enter')return;e.preventDefault();e.stopPropagation();
 hasExchange.checked=!hasExchange.checked;hasExchange.dispatchEvent(new Event('change'));
 (hasExchange.checked?document.querySelector('[name=exchange_brand]'):document.getElementById('discount')).focus()});
document.getElementById('exchangeImage').addEventListener('keydown',e=>{if(e.key!=='Enter')return;e.preventDefault();e.stopPropagation();document.querySelector('select[name=customer_id]').focus()});
document.getElementById('mainForm').addEventListener('submit',e=>{if(!rows.children.length){e.preventDefault();topCombo.focusField();document.getElementById('productSearch').click()}});
window.__posCalc=calc;window.__posResetPaid=()=>{paidManual=false;n=0};window.__posFocusProduct=()=>topCombo.focusField();
calc();
/* Page open hotay hi cursor Product Select field par */
topCombo.focusField();
</script>
@endsection
