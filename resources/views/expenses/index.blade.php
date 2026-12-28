@extends('layouts.app') @section('title','Expenses') @section('content')
<div class="scroll-page">
<div class="page-head"><div><h2>Expenses</h2><p>Shop ke roz ke kharche — rent, bijli, salary, transport waghera.</p></div></div>
<div class="grid gap-4 sm:grid-cols-3">
<div class="stat-card red"><p class="text-sm font-semibold text-slate-500">Today Expense</p><p class="mt-1 text-2xl font-extrabold text-red-600">Rs {{ number_format($todayTotal) }}</p></div>
<div class="stat-card navy"><p class="text-sm font-semibold text-slate-500">This Month Expense</p><p class="mt-1 text-2xl font-extrabold text-[#071f4d]">Rs {{ number_format($monthTotal) }}</p></div>
<div class="stat-card"><p class="text-sm font-semibold text-slate-500">Total Expenses</p><p class="mt-1 text-2xl font-extrabold text-emerald-700">Rs {{ number_format($total) }}</p></div>
</div>
<div class="table-card"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-4"><div><h2 class="font-bold text-[#071f4d]">Expense List</h2><p class="text-sm text-slate-500">Search, category ya date se filter karen.</p></div>
<div class="flex flex-wrap gap-2"><form method="GET" class="flex flex-wrap gap-2"><input name="search" value="{{ request('search') }}" placeholder="Expense search..." class="input w-52" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"><select name="category" class="input w-44" onchange="this.form.submit()"><option value="">All Categories</option>@foreach($categories as $c)<option @selected($category===$c)>{{ $c }}</option>@endforeach</select><input type="date" name="from" value="{{ request('from') }}" class="input w-40" onchange="this.form.submit()" title="From date"><input type="date" name="to" value="{{ request('to') }}" class="input w-40" onchange="this.form.submit()" title="To date"></form>
@can('expenses.create')<a href="{{ route('expenses.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus"/> Add Expense</a>@endcan</div></div>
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
