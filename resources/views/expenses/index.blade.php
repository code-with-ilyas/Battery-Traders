@extends('layouts.app') @section('title','Expenses') @section('content')
<div class="scroll-page">
<div class="page-head"><div><h2>Expenses</h2><p>Roz ke kharche — rent, bijli, salary</p></div>@can('expenses.create')<a href="{{ route('expenses.create') }}" class="btn-primary">+ Add Expense</a>@endcan</div>
<div class="pill-row"><a href="{{ route('expenses.index',array_filter(['search'=>request('search'),'from'=>request('from'),'to'=>request('to')])) }}" class="pill {{ !$category?'active':'' }}">All</a>@foreach($categories as $c)<a href="{{ route('expenses.index',array_filter(['category'=>$c,'search'=>request('search'),'from'=>request('from'),'to'=>request('to')])) }}" class="pill {{ $category===$c?'active':'' }}">{{ $c }}</a>@endforeach</div>
<div class="filter-card"><form method="GET" class="flex flex-wrap items-center gap-3">@if($category)<input type="hidden" name="category" value="{{ $category }}">@endif<label class="flex items-center gap-2">From <input type="date" name="from" value="{{ request('from') }}" class="input w-40" onchange="this.form.submit()" title="From date"></label><label class="flex items-center gap-2">To <input type="date" name="to" value="{{ request('to') }}" class="input w-40" onchange="this.form.submit()" title="To date"></label><input name="search" value="{{ request('search') }}" placeholder="Live search..." class="input min-w-52 flex-1" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"></form></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="stat-card"><p class="text-sm font-semibold text-slate-500">Today</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($todayTotal) }}</p></div>
<div class="stat-card navy"><p class="text-sm font-semibold text-slate-500">This Month</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($monthTotal) }}</p></div>
<div class="stat-card"><p class="text-sm font-semibold text-slate-500">Total Expense</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($total) }}</p></div>
<div class="stat-card navy"><p class="text-sm font-semibold text-slate-500">Entries</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">{{ number_format($items->total()) }}</p></div>
</div>
<div class="table-card">
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Date</th><th class="th">Category</th><th class="th">Title / Description</th><th class="th">Method</th><th class="th text-right">Amount</th><th class="th text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($items as $item)<tr class="hover:bg-slate-50"><td class="td">{{ $items->firstItem()+$loop->index }}</td><td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->category"/></td>
<td class="td font-semibold">{{ $item->expense_date?->format('d-m-Y') }}</td>
<td class="td"><span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-700">{{ $item->category }}</span></td>
<td class="td font-semibold text-slate-900">{{ $item->title ?: $item->category }}@if($item->description)<span class="block text-xs font-normal text-slate-500">{{ $item->description }}</span>@endif</td>
<td class="td">{{ $item->payment_method }}</td>
<td class="td text-right font-extrabold text-red-600">Rs {{ number_format($item->amount) }}</td>
<td class="td"><div class="actions">
@can('expenses.edit')<a href="{{ route('expenses.edit',$item) }}" class="icon-btn" title="Edit"><x-btn-icon name="pencil"/></a>@endcan
@can('expenses.delete')<form method="POST" action="{{ route('expenses.destroy',$item) }}" onsubmit="return confirm('Expense delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete"><x-btn-icon name="trash"/></button></form>@endcan
</div></td></tr>
@empty<tr><td colspan="8" class="td py-10 text-center text-slate-500">Koi expense nahi mila. Add Expense se pehla kharcha likhen.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-200 p-4">{{ $items->links() }}</div></div>
</div>
@endsection
