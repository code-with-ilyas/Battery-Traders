@extends('layouts.app') @section('title','Warranty Card') @section('content')
<div class="show-page">
<style>@media print{body *{visibility:hidden}#warranty-card,#warranty-card *{visibility:visible}#warranty-card{position:absolute;inset:0;margin:24px;box-shadow:none!important}}</style>
<div class="show-head"><div><h2 class="text-xl font-extrabold text-[#071f4d]">Warranty — {{ $item->displayProduct() }}</h2><p class="text-sm text-slate-500">{{ $item->displayCustomer() }} • {{ $item->statusLabel() }} • Expiry {{ $item->expiry_date?->format('d-m-Y') }}</p></div>
<div class="flex gap-2"><a href="{{ route('warranties.index') }}" class="btn-light btn-sm"><x-btn-icon name="arrow-left"/> Back</a>@can('warranty.create')<a href="{{ route('warranties.edit',$item) }}" class="btn-light btn-sm"><x-btn-icon name="pencil"/> Edit</a>@endcan<button onclick="window.print()" class="btn-light btn-sm"><x-btn-icon name="photo"/> Print Warranty Card</button><button onclick="printClaimInvoice()" class="btn-primary btn-sm"><x-btn-icon name="photo"/> Print Claim Invoice</button></div></div>

<div id="warranty-card" class="card overflow-hidden shadow-sm">
  <div class="flex flex-wrap items-center justify-between gap-4 bg-gradient-to-r from-[#071f4d] to-emerald-800 p-6 text-white">
    <div class="flex items-center gap-4"><img src="{{ $logo }}" alt="{{ $company }}" class="h-16 w-16 rounded-full bg-white object-contain p-1"><div><p class="text-xl font-extrabold">{{ $company }}</p><p class="text-sm text-blue-100">{{ $address }}</p>@if($phone)<p class="text-sm text-blue-100">{{ $phone }}</p>@endif</div></div>
    <div class="text-right"><p class="text-2xl font-extrabold tracking-wide">WARRANTY CARD</p><span class="mt-1 inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-bold">{{ $item->statusLabel() }}</span></div>
  </div>
  <div class="p-6" style="display:grid;grid-template-columns:220px 1fr;gap:24px;align-items:center">
    <div class="flex flex-col items-center justify-center"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayProduct()"/><p class="mt-3 text-center text-sm font-bold text-[#071f4d]">{{ $item->displayProduct() }}</p></div>
    <dl class="text-sm" style="display:grid;grid-template-columns:1fr 1fr;column-gap:32px;row-gap:12px">
      @foreach([['Customer',$item->displayCustomer()],['Phone',$item->displayPhone() ?: '—'],['Battery',$item->displayProduct()],['Invoice Number',$item->invoice_no ?: '—'],['Serial Number',$item->serial_no ?: '—'],['Purchase Date',$item->purchase_date?->format('d-m-Y')],['Warranty',$item->warranty_months.' months'],['Expiry Date',$item->expiry_date?->format('d-m-Y')]] as [$l,$v])
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2"><dt class="font-semibold text-slate-500">{{ $l }}</dt><dd class="text-right font-bold text-slate-900">{{ $v }}</dd></div>
      @endforeach
    </dl>
  </div>
  @if($item->note)<p class="border-t border-slate-100 px-6 py-3 text-sm text-slate-600">Note: {{ $item->note }}</p>@endif
  <p class="border-t border-slate-100 bg-slate-50 px-6 py-3 text-xs text-slate-500">Claim ke waqt ye warranty card, invoice number ya serial number lazmi layen. Warranty expiry date tak valid hai.</p>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[380px_1fr]">
@can('warranty.claim')
<div class="card h-fit p-6"><h3 class="font-bold text-[#071f4d]">New Warranty Claim</h3><p class="text-sm text-slate-500">Customer ki complaint likhen — claim Pending status se shuru hoga.</p>
<form method="POST" action="{{ route('warranties.claims.store',$item) }}" class="mt-4 space-y-4">@csrf
<div><label class="label">Claim Date *</label><input type="date" name="claim_date" value="{{ now()->toDateString() }}" class="input" required></div>
<div><label class="label">Problem *</label><textarea name="problem" rows="3" class="input" placeholder="Battery charge nahi ho rahi / backup kam hai..." required></textarea></div>
<button class="btn-primary btn-sm"><x-btn-icon name="plus"/> Add Claim</button></form></div>
@endcan

<div class="card overflow-hidden"><div class="border-b border-slate-200 p-5"><h3 class="font-bold text-[#071f4d]">Claim History</h3><p class="text-sm text-slate-500">Pending, Approved, Rejected aur Replaced claims ki poori history.</p></div>
<div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Problem</th><th class="th">Status</th><th class="th">Replacement / Note</th><th class="th text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($item->claims as $claim)<tr class="hover:bg-slate-50"><td class="td">{{ $loop->iteration }}</td><td class="td">{{ $claim->claim_date?->format('d-m-Y') }}</td>
<td class="td">{{ $claim->problem }}@if($claim->user)<span class="block text-xs text-slate-500">{{ $claim->user->name }}</span>@endif</td>
<td class="td"><span class="rounded-full px-2 py-1 text-xs font-bold {{ $claim->status==='pending'?'bg-amber-50 text-amber-700':($claim->status==='rejected'?'bg-red-50 text-red-700':($claim->status==='replaced'?'bg-blue-50 text-blue-700':'bg-emerald-50 text-emerald-700')) }}">{{ $claim->statusLabel() }}</span></td>
<td class="td">{{ $claim->replacement_detail ?: '—' }}@if($claim->resolution_note)<span class="block text-xs text-slate-500">{{ $claim->resolution_note }}</span>@endif</td>
<td class="td"><div class="actions">
@can('warranty.approve')
<details class="relative"><summary class="icon-btn cursor-pointer list-none" title="Claim Status Update"><x-btn-icon name="pencil"/></summary>
<form method="POST" action="{{ route('warranties.claims.update',[$item,$claim]) }}" class="absolute right-0 z-20 mt-2 w-72 space-y-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl">@csrf @method('PUT')
<div><label class="label">Status</label><select name="status" class="input">@foreach(\App\Models\WarrantyClaim::STATUSES as $key=>$label)<option value="{{ $key }}" @selected($claim->status===$key)>{{ $label }}</option>@endforeach</select></div>
<div><label class="label">Replacement Detail</label><input name="replacement_detail" value="{{ $claim->replacement_detail }}" class="input" placeholder="Nayi battery / serial"></div>
<div><label class="label">Resolution Note</label><input name="resolution_note" value="{{ $claim->resolution_note }}" class="input"></div>
<button class="btn-primary btn-sm w-full"><x-btn-icon name="check"/> Save Status</button></form></details>
<form method="POST" action="{{ route('warranties.claims.destroy',[$item,$claim]) }}" onsubmit="return confirm('Claim delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete Claim"><x-btn-icon name="trash"/></button></form>
@endcan
</div></td></tr>
@empty<tr><td colspan="6" class="td py-10 text-center text-slate-500">Abhi tak koi claim nahi hai.</td></tr>@endforelse</tbody></table></div></div>
</div>
</div>

@include('partials.invoice-print-style')
<style>@media print{body.printing-claim #warranty-card,body.printing-claim #warranty-card *{visibility:hidden!important}body:not(.printing-claim) #claim-invoice-print,body:not(.printing-claim) #claim-invoice-print *{visibility:hidden!important;display:none!important}}</style>
<script>function printClaimInvoice(){document.body.classList.add('printing-claim');window.print();}window.addEventListener('afterprint',function(){document.body.classList.remove('printing-claim')});@if(request('print')==='claim')window.addEventListener('load',function(){setTimeout(printClaimInvoice,300)});@endif</script>
<div class="inv-print inv-bw" id="claim-invoice-print">
 @include('partials.invoice-print-header',['urduName'=>true])
 <div class="inv-band-wrap"><span class="inv-band-line"></span><span class="inv-band-hatch"></span><div class="inv-band">CLAIM INVOICE</div><span class="inv-band-barcode"></span><span class="inv-band-line"></span></div>
 <div class="inv-meta">
  <div class="box grow"><table>
   <tr><td>Customer:</td><td><b>{{ strtoupper($item->displayCustomer()) }}</b></td></tr>
   <tr><td>Bill Address:</td><td>{{ strtoupper($item->customer?->address ?? '') }}</td></tr>
   <tr><td>Ref / DC No:</td><td>{{ $item->invoice_no }}</td></tr>
   <tr><td>Mob No:</td><td>{{ $item->displayPhone() }}</td></tr>
  </table></div>
  <div class="box"><table>
   <tr><td>Claim Invoice No:</td><td>{{ $item->invoice_no ?: 'IV-'.str_pad($item->id,4,'0',STR_PAD_LEFT) }}</td></tr>
   <tr><td>Date:</td><td>{{ strtoupper(now()->format('d-M-Y')) }}</td></tr>
   <tr><td>Time:</td><td>{{ now()->format('h:i:s A') }}</td></tr>
   <tr><td>Salesman:</td><td>{{ auth()->user()?->name }}</td></tr>
  </table></div>
 </div>
 <table class="inv-table"><thead><tr><th>S.no</th><th>Quantity</th><th>Products</th><th>Total Battery</th><th>Claim Issue</th><th>Remaining</th></tr></thead><tbody>
 @forelse($item->claims as $claim)<tr><td class="ctr">{{ $loop->iteration }}</td><td class="ctr">1</td><td>{{ strtoupper($item->displayProduct()) }}</td><td class="ctr">1</td><td>{{ $claim->problem }} ({{ $claim->statusLabel() }})</td><td></td></tr>
 @empty<tr><td class="ctr">1</td><td class="ctr">1</td><td>{{ strtoupper($item->displayProduct()) }}</td><td class="ctr">1</td><td></td><td></td></tr>@endforelse
 <tr><td colspan="6" style="text-align:center"><b>Items: {{ max(1,$item->claims->count()) }}</b></td></tr>
 </tbody></table>
 @include('partials.invoice-print-footer')
</div>

@endsection
