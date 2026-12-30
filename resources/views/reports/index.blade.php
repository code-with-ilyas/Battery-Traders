@extends('layouts.app') @section('title','Reports') @section('content')
<div class="scroll-page">
<style>@media print{aside,header,nav,.no-print{display:none!important}main{padding:0!important}.card{box-shadow:none!important;border:1px solid #cbd5e1}body{background:#fff}.scroll-page .print-head{display:block!important}}</style>
<div class="page-head no-print"><div><h2>Reports</h2><p>Sales, profit aur stock ki report</p></div><div class="flex items-center gap-2"><a href="{{ route('reports.download',array_filter(['type'=>$type,'from'=>$from->toDateString(),'to'=>$to->toDateString(),'search'=>$search,'filter'=>request('filter')])) }}" class="btn-primary">Download</a><button type="button" onclick="window.print()" class="btn-primary">Print A4</button></div></div>
<div class="pill-row no-print">@foreach($types as $k=>$label)<a href="{{ route('reports.index',array_filter(['type'=>$k,'from'=>$from->toDateString(),'to'=>$to->toDateString(),'search'=>$search])) }}" class="pill {{ $type===$k?'active':'' }}">{{ str_replace([' Report',' / Low Stock'],'',$label) }}</a>@endforeach</div>
<div class="filter-card no-print">
<form method="GET" class="flex flex-wrap items-center gap-3">
<input type="hidden" name="type" value="{{ $type }}">
<label class="flex items-center gap-2">From <input type="date" name="from" value="{{ $from->toDateString() }}" class="input w-40" onchange="this.form.submit()" title="From date"></label>
<label class="flex items-center gap-2">To <input type="date" name="to" value="{{ $to->toDateString() }}" class="input w-40" onchange="this.form.submit()" title="To date"></label>
<input name="search" value="{{ $search }}" placeholder="Live search..." class="input min-w-52 flex-1" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)">
@if($type==='stock')<select name="filter" class="input w-44" onchange="this.form.submit()"><option value="">All Stock</option><option value="low" @selected(request('filter')==='low')>Low Stock Only</option></select>@endif
</form></div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
@foreach($totals as $label=>$value)<div class="stat-card {{ $loop->even?'navy':'' }}"><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">{{ str_contains($label,'Products')||str_contains($label,'Stock')&&!str_contains($label,'Value')||in_array($label,['Customers','Suppliers','Active Warranty','Expiring Soon','Expired']) ? number_format($value) : 'Rs '.number_format($value) }}</p></div>@endforeach
</div>
<div class="table-card">
<div class="print-head border-b border-slate-200 p-5 text-center"><h2 class="text-xl font-extrabold text-[#071f4d]">{{ $company }}</h2><p class="font-bold">{{ $types[$type] }}</p><p class="text-sm text-slate-500">{{ $from->format('d-m-Y') }} se {{ $to->format('d-m-Y') }} tak</p></div>

@if($type==='profit' && $profit)
<div class="p-5"><table class="w-full text-sm"><tbody class="divide-y divide-slate-100">
<tr><td class="td font-semibold">Total Sales</td><td class="td text-right font-bold">Rs {{ number_format($profit['sales']) }}</td></tr>
<tr><td class="td font-semibold">Sold Batteries ki Cost</td><td class="td text-right font-bold text-red-600">− Rs {{ number_format($profit['cost']) }}</td></tr>
<tr><td class="td font-semibold">Gross Profit</td><td class="td text-right font-extrabold">Rs {{ number_format($profit['gross']) }}</td></tr>
<tr><td class="td font-semibold">Old Battery Sold Profit/Loss</td><td class="td text-right font-bold {{ $profit['oldProfit']<0?'text-red-600':'text-emerald-700' }}">{{ $profit['oldProfit']<0?'−':'+' }} Rs {{ number_format(abs($profit['oldProfit'])) }}</td></tr>
<tr><td class="td font-semibold">Expenses</td><td class="td text-right font-bold text-red-600">− Rs {{ number_format($profit['expenses']) }}</td></tr>
<tr class="bg-slate-50"><td class="td font-extrabold">Net Profit</td><td class="td text-right text-xl font-extrabold {{ $profit['net']<0?'text-red-600':'text-emerald-700' }}">Rs {{ number_format($profit['net']) }}</td></tr>
<tr><td class="td text-slate-500">Is period ki Purchases (maloomat ke liye)</td><td class="td text-right text-slate-500">Rs {{ number_format($profit['purchases']) }}</td></tr>
</tbody></table></div>
@else
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr>
@if($type==='sales')<th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Invoice</th><th class="th">Customer</th><th class="th text-right">Total</th><th class="th text-right">Received</th><th class="th text-right">Remaining</th>
@elseif($type==='purchases')<th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Invoice</th><th class="th">Supplier</th><th class="th text-right">Total</th><th class="th text-right">Paid</th><th class="th text-right">Payable</th>
@elseif($type==='expenses')<th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Category</th><th class="th">Title</th><th class="th">Method</th><th class="th text-right">Amount</th>
@elseif($type==='stock')<th class="th">S.No</th><th class="th">Image</th><th class="th">Product</th><th class="th">SKU</th><th class="th text-right">Stock</th><th class="th text-right">Min Stock</th><th class="th text-right">Stock Value</th>
@elseif($type==='customers'||$type==='suppliers')<th class="th">S.No</th><th class="th">Image</th><th class="th">Name</th><th class="th">Phone</th><th class="th text-right">{{ $type==='customers'?'Receivable':'Payable' }}</th>
@elseif($type==='exchange')<th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Old Battery</th><th class="th">Customer</th><th class="th text-right">Exchange Value</th><th class="th">Status</th><th class="th text-right">Sold / Profit</th>
@elseif($type==='warranty')<th class="th">S.No</th><th class="th">Image</th><th class="th">Customer</th><th class="th">Battery</th><th class="th">Invoice / Serial</th><th class="th">Expiry</th><th class="th">Status</th>
@endif
</tr></thead><tbody class="divide-y divide-slate-100">
@forelse($items as $item)<tr class="hover:bg-slate-50"><td class="td">{{ $items->firstItem()+$loop->index }}</td>
@if($type==='sales')<td class="td"><x-image-thumb :url="$item->customer?->imageUrl()" :alt="$item->customerName()"/></td><td class="td">{{ $item->sale_date->format('d-m-Y') }}</td><td class="td font-semibold">{{ $item->invoice_no }}</td><td class="td">{{ $item->customerName() }}</td><td class="td text-right font-bold">Rs {{ number_format($item->total) }}</td><td class="td text-right text-emerald-700 font-bold">Rs {{ number_format($item->paid_amount) }}</td><td class="td text-right font-bold {{ $item->remaining()>0?'text-red-600':'' }}">Rs {{ number_format($item->remaining()) }}</td>
@elseif($type==='purchases')<td class="td"><x-image-thumb :url="$item->supplier?->imageUrl()" :alt="$item->supplier?->name"/></td><td class="td">{{ $item->purchase_date->format('d-m-Y') }}</td><td class="td font-semibold">{{ $item->invoice_no ?: '—' }}</td><td class="td">{{ $item->supplier?->name }}</td><td class="td text-right font-bold">Rs {{ number_format($item->total) }}</td><td class="td text-right text-emerald-700 font-bold">Rs {{ number_format($item->paid_amount) }}</td><td class="td text-right font-bold {{ $item->remaining()>0?'text-red-600':'' }}">Rs {{ number_format($item->remaining()) }}</td>
@elseif($type==='expenses')<td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->category"/></td><td class="td">{{ $item->expense_date?->format('d-m-Y') }}</td><td class="td font-semibold">{{ $item->category }}</td><td class="td">{{ $item->title ?: '—' }}</td><td class="td">{{ $item->payment_method }}</td><td class="td text-right font-bold text-red-600">Rs {{ number_format($item->amount) }}</td>
@elseif($type==='stock')<td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->name"/></td><td class="td font-semibold">{{ $item->brand?->name }} {{ $item->name }} {{ $item->model }}</td><td class="td">{{ $item->sku }}</td><td class="td text-right font-extrabold {{ $item->is_low_stock?'text-red-600':'' }}">{{ $item->current_stock }}</td><td class="td text-right">{{ $item->min_stock }}</td><td class="td text-right font-bold">Rs {{ number_format($item->current_stock*$item->purchase_price) }}</td>
@elseif($type==='customers'||$type==='suppliers')<td class="td"><x-image-thumb :url="$item['model']->imageUrl()" :alt="$item['model']->name"/></td><td class="td font-semibold">{{ $item['model']->name }}</td><td class="td">{{ $item['model']->phone ?: '—' }}</td><td class="td text-right font-extrabold {{ $type==='customers'?'text-emerald-700':'text-red-600' }}">Rs {{ number_format($item['balance']) }}</td>
@elseif($type==='exchange')<td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayName()"/></td><td class="td">{{ $item->received_date?->format('d-m-Y') }}</td><td class="td font-semibold">{{ $item->displayName() }}<span class="block text-xs font-normal text-slate-500">{{ $item->condition }} • Qty {{ $item->quantity }}</span></td><td class="td">{{ $item->customer?->name ?? 'Walk-in' }}</td><td class="td text-right font-bold">Rs {{ number_format($item->exchange_value) }}</td><td class="td">{{ $item->isSold()?'Sold':'In Stock' }}</td><td class="td text-right font-bold">{{ $item->isSold()?'Rs '.number_format($item->sold_amount).' / '.($item->profit()>=0?'Profit ':'Loss ').number_format(abs($item->profit())):'—' }}</td>
@elseif($type==='warranty')<td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayProduct()"/></td><td class="td font-semibold">{{ $item->displayCustomer() }}</td><td class="td">{{ $item->displayProduct() }}</td><td class="td">{{ $item->invoice_no ?: '—' }}<span class="block text-xs text-slate-500">{{ $item->serial_no ?: '' }}</span></td><td class="td font-bold">{{ $item->expiry_date?->format('d-m-Y') }}</td><td class="td">{{ $item->statusLabel() }}</td>
@endif
</tr>
@empty<tr><td colspan="8" class="td py-10 text-center text-slate-500">Is report mein koi record nahi mila.</td></tr>@endforelse
</tbody></table></div><div class="no-print border-t border-slate-200 p-4">{{ $items->links() }}</div>
@endif
</div>
</div>
@endsection
