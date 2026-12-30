@extends('layouts.app') @section('title','Sale Invoice') @section('content')
<div class="show-page">
<div class="show-head"><div><h2 class="text-xl font-extrabold text-[#071f4d]">Sale {{ $item->invoice_no?:'#'.$item->id }}</h2><p class="text-sm text-slate-500">{{ $item->customerName() }} • {{ $item->sale_date->format('d-m-Y') }} • {{ $item->payment_method }}</p></div><div class="flex gap-2"><a href="{{ route('sales.index') }}" class="btn-light btn-sm"><x-btn-icon name="arrow-left"/> Back</a>@can('warranty.create')<a href="{{ route('warranties.create',['sale_id'=>$item->id]) }}" class="btn-light btn-sm"><x-btn-icon name="plus"/> Add Warranty</a>@endcan<button onclick="window.print()" class="btn-primary btn-sm"><x-btn-icon name="photo"/> Print</button></div></div>
<div class="card overflow-hidden"><div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Product</th><th class="th">Qty</th><th class="th">Unit Price</th><th class="th">Total</th></tr></thead><tbody class="divide-y divide-slate-100">@foreach($item->items as $row)<tr><td class="td">{{ $loop->iteration }}</td><td class="td"><x-image-thumb :url="$row->product->imageUrl()" :alt="$row->product->name"/></td><td class="td font-semibold">{{ $row->product->name }}<span class="block text-xs font-normal text-slate-500">{{ $row->product->brand?->name }} {{ $row->product->sku }}</span></td><td class="td">{{ $row->quantity }}</td><td class="td">Rs {{ number_format($row->unit_price) }}</td><td class="td font-bold">Rs {{ number_format($row->total) }}</td></tr>@endforeach</tbody></table></div>
<div class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-5">@foreach([['Subtotal',$item->subtotal],['Discount',$item->discount],['Old Battery Exchange',$item->exchange_value],['Payable Total',$item->total],['Paid',$item->paid_amount]] as [$l,$v])<div><p class="text-sm font-semibold text-slate-500">{{ $l }}</p><p class="text-lg font-extrabold text-[#071f4d]">Rs {{ number_format($v) }}</p></div>@endforeach</div>
@if($item->oldBattery)<div class="flex flex-wrap items-center gap-4 border-t border-emerald-100 bg-emerald-50/60 p-5"><x-image-thumb :url="$item->oldBattery->imageUrl()" :alt="$item->oldBattery->displayName()"/><div><p class="font-bold text-[#071f4d]">Old Battery Exchange: {{ $item->oldBattery->displayName() }} — {{ $item->oldBattery->condition }}</p><p class="text-sm text-slate-600">Qty {{ $item->oldBattery->quantity }}{{ $item->oldBattery->plates?' • '.$item->oldBattery->plates:'' }}{{ $item->oldBattery->weight?' • '.rtrim(rtrim(number_format($item->oldBattery->weight,2),'0'),'.').' kg':'' }} • Value Rs {{ number_format($item->oldBattery->exchange_value) }} • {{ $item->oldBattery->isSold()?'Sold Rs '.number_format($item->oldBattery->sold_amount):'Old stock mein hai' }}</p></div></div>@endif
<div class="border-t border-slate-200 bg-slate-50 p-5 text-right"><span class="font-semibold text-slate-500">Remaining: </span><span class="text-xl font-extrabold {{ $item->remaining()>0?'text-red-600':'text-emerald-700' }}">Rs {{ number_format($item->remaining()) }}</span>@if($item->note)<p class="mt-1 text-sm text-slate-500">{{ $item->note }}</p>@endif</div></div>
</div>

@include('partials.invoice-print-style')
@php
 $gross=(float)$item->subtotal-(float)$item->discount;
 $bank=str_contains(strtolower((string)$item->payment_method),'bank')?(float)$item->paid_amount:0;
 $received=(float)$item->paid_amount-$bank;
 $previous=$item->customer?round($item->customer->balance()-$item->remaining(),2):0;
 $remaining=round($previous+$gross-(float)$item->exchange_value-(float)$item->paid_amount,2);
@endphp
<div class="inv-print inv-bw" id="sale-invoice-print">
 @include('partials.invoice-print-header',['urduName'=>true])
 <div class="inv-band-wrap"><span class="inv-band-line"></span><span class="inv-band-hatch"></span><div class="inv-band">SALE INVOICE</div><span class="inv-band-barcode"></span><span class="inv-band-line"></span></div>
 <div class="inv-meta">
  <div class="box grow"><table>
   <tr><td>Customer:</td><td><b>{{ strtoupper($item->customerName()) }}</b></td></tr>
   <tr><td>Bill Address:</td><td>{{ strtoupper($item->customer?->address ?? '') }}</td></tr>
   <tr><td>Mob No:</td><td>{{ $item->customer?->whatsapp ?: $item->customer?->phone }}</td></tr>
  </table></div>
  <div class="box"><table>
   <tr><td>Invoice No:</td><td>{{ $item->invoice_no ?: 'IV-'.str_pad($item->id,4,'0',STR_PAD_LEFT) }}</td></tr>
   <tr><td>Date:</td><td>{{ strtoupper($item->sale_date->format('d-M-Y')) }}</td></tr>
   <tr><td>Time:</td><td>{{ $item->created_at?->format('h:i:s A') }}</td></tr>
   <tr><td>Salesman:</td><td>{{ $item->user?->name }}</td></tr>
  </table></div>
 </div>
 <table class="inv-table"><thead><tr><th>Sr #</th><th>Product Name</th><th>Brand</th><th>Qty</th><th>Unit Price (PKR)</th><th>Gross Amount (PKR)</th></tr></thead><tbody>
 @foreach($item->items as $row)<tr><td class="ctr">{{ $loop->iteration }}</td><td>{{ strtoupper($row->product->model ?: $row->product->name) }}</td><td>{{ strtoupper($row->product->brand?->name ?? '') }}</td><td class="ctr">{{ $row->quantity }}</td><td class="num">{{ number_format($row->unit_price,2) }}</td><td class="num">{{ number_format($row->total,2) }}</td></tr>@endforeach
 </tbody></table>
 <div class="inv-words"><b>Amount in Words:</b> {{ \App\Support\AmountInWords::make($gross) }}</div>
 <table class="inv-totals">
  <tr><td>Total amount</td><td>{{ number_format($gross,2) }}</td></tr>
  <tr><td>Previous amount</td><td>{{ number_format($previous,2) }}</td></tr>
  <tr><td>Scrap rate</td><td>{{ number_format($item->exchange_value,2) }}</td></tr>
  <tr><td>Received amount</td><td>{{ number_format($received,2) }}</td></tr>
  <tr><td>Bank amount</td><td>{{ number_format($bank,2) }}</td></tr>
  <tr><td><b>Remaining Amount</b></td><td>{{ number_format($remaining,2) }}</td></tr>
 </table>
 @include('partials.invoice-print-footer')
</div>

@if(request()->boolean('auto_print'))
<script>
window.addEventListener('afterprint',function(){window.location.href='{{ route('sales.create') }}';});
window.addEventListener('load',function(){setTimeout(function(){window.print();},300);});
</script>
@endif
@endsection
