@extends('layouts.app') @section('title','Old Battery Exchange') @section('content')
<div class="index-page">
<div class="mb-5 grid gap-4 sm:grid-cols-3">
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Old Battery Stock</p><p class="mt-1 text-3xl font-extrabold text-[#071f4d]">{{ $stockQty }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Old Stock Value</p><p class="mt-1 text-3xl font-extrabold text-[#071f4d]">Rs {{ number_format($stockValue) }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Sold Profit / Loss</p><p class="mt-1 text-3xl font-extrabold {{ $soldProfit>=0?'text-emerald-700':'text-red-600' }}">Rs {{ number_format($soldProfit) }}</p></div>
</div>
<div class="card overflow-hidden"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5"><div><h2 class="font-bold text-[#071f4d]">Old Battery Exchange</h2><p class="text-sm text-slate-500">Purani batteries ka alag stock — nayi inventory se alag. POS sale mein exchange karne par yahan auto add hoti hai.</p></div>
<div class="flex flex-wrap gap-2"><form method="GET" class="flex gap-2"><input name="search" value="{{ request('search') }}" placeholder="Brand / customer / invoice search..." class="input w-60" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"><select name="status" class="input w-36" onchange="this.form.submit()"><option value="">All</option><option value="in_stock" @selected($status==='in_stock')>In Stock</option><option value="sold" @selected($status==='sold')>Sold</option></select></form>
@can('exchanges.create')<a href="{{ route('old-batteries.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus"/> Add Old Battery</a>@endcan</div></div>
<div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Old Battery</th><th class="th">Condition</th><th class="th">Plates / Weight</th><th class="th">Qty</th><th class="th">Exchange Value</th><th class="th">Customer / Invoice</th><th class="th">Status</th><th class="th">Sold / Profit</th><th class="th text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($items as $item)<tr class="hover:bg-slate-50"><td class="td">{{ $items->firstItem()+$loop->index }}</td><td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayName()"/></td>
<td class="td">{{ $item->received_date?->format('d-m-Y') }}</td>
<td class="td font-semibold text-slate-900">{{ $item->displayName() }}</td>
<td class="td">{{ $item->condition }}</td>
<td class="td">{{ $item->plates?:'—' }}{{ $item->weight?' / '.rtrim(rtrim(number_format($item->weight,2),'0'),'.').' kg':'' }}</td>
<td class="td">{{ $item->quantity }}</td>
<td class="td font-bold">Rs {{ number_format($item->exchange_value) }}</td>
<td class="td">{{ $item->customer?->name ?? 'Walk-in' }}@if($item->sale)<a class="block text-xs font-semibold text-emerald-700 underline" href="{{ route('sales.show',$item->sale) }}">{{ $item->sale->invoice_no }}</a>@endif</td>
<td class="td"><span class="rounded-full px-2 py-1 text-xs font-bold {{ $item->isSold()?'bg-slate-100 text-slate-600':'bg-emerald-50 text-emerald-700' }}">{{ $item->isSold()?'Sold':'In Stock' }}</span></td>
<td class="td">@if($item->isSold())Rs {{ number_format($item->sold_amount) }}<span class="block text-xs font-bold {{ $item->profit()>=0?'text-emerald-700':'text-red-600' }}">{{ $item->profit()>=0?'Profit':'Loss' }} Rs {{ number_format(abs($item->profit())) }}</span>@else — @endif</td>
<td class="td"><div class="actions">
@if(!$item->isSold())@can('exchanges.edit')<a href="{{ route('old-batteries.sell',$item) }}" class="icon-btn" title="Sell Old Battery"><x-btn-icon name="check"/></a>@endcan @endif
@can('exchanges.edit')<a href="{{ route('old-batteries.edit',$item) }}" class="icon-btn" title="Edit"><x-btn-icon name="pencil"/></a>@endcan
@if(!$item->sale_id)@can('exchanges.delete')<form method="POST" action="{{ route('old-batteries.destroy',$item) }}" onsubmit="return confirm('Old battery delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete"><x-btn-icon name="trash"/></button></form>@endcan @endif
</div></td></tr>
@empty<tr><td colspan="12" class="td py-10 text-center text-slate-500">Koi old battery nahi mili. POS Sale mein exchange karen ya Add Old Battery se add karen.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-200 p-4">{{ $items->links() }}</div></div>
</div>
@endsection
