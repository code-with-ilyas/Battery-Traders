@extends('layouts.app') @section('title','Warranty') @section('content')
<div class="index-page">
<div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Active Warranty</p><p class="mt-1 text-3xl font-extrabold text-emerald-700">{{ $activeCount }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Expiring Soon (30 din)</p><p class="mt-1 text-3xl font-extrabold text-amber-600">{{ $expiringSoonCount }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Expired Warranty</p><p class="mt-1 text-3xl font-extrabold text-red-600">{{ $expiredCount }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Pending Claims</p><p class="mt-1 text-3xl font-extrabold text-[#071f4d]">{{ $pendingClaims }}</p></div>
</div>
<div class="card overflow-hidden"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5"><div><h2 class="font-bold text-[#071f4d]">Warranty</h2><p class="text-sm text-slate-500">Invoice number, serial number ya customer phone se warranty foran search karen.</p></div>
<div class="flex flex-wrap gap-2"><form method="GET" class="flex gap-2"><input name="search" value="{{ request('search') }}" placeholder="Invoice / serial / phone search..." class="input w-64" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"><select name="status" class="input w-40" onchange="this.form.submit()"><option value="">All Status</option><option value="active" @selected($status==='active')>Active</option><option value="expiring_soon" @selected($status==='expiring_soon')>Expiring Soon</option><option value="expired" @selected($status==='expired')>Expired</option></select></form>
@can('warranty.create')<a href="{{ route('warranties.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus"/> Add Warranty</a>@endcan</div></div>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Customer</th><th class="th">Battery</th><th class="th">Invoice / Serial</th><th class="th">Expiry</th><th class="th">Status</th><th class="th">Claims</th><th class="th text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($items as $item)<tr class="hover:bg-slate-50"><td class="td">{{ $items->firstItem()+$loop->index }}</td><td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->displayProduct()"/></td>
<td class="td font-semibold text-slate-900">{{ $item->displayCustomer() }}@if($item->displayPhone())<span class="block text-xs font-normal text-slate-500">{{ $item->displayPhone() }}</span>@endif</td>
<td class="td">{{ $item->displayProduct() }}<span class="block text-xs text-slate-500">{{ $item->warranty_months }} months warranty</span></td>
<td class="td">{{ $item->invoice_no ?: '—' }}<span class="block text-xs text-slate-500">{{ $item->serial_no ?: 'Serial nahi likha' }}</span></td>
<td class="td font-bold">{{ $item->expiry_date?->format('d-m-Y') }}@if($item->daysLeft()!==null)<span class="block text-xs font-semibold {{ $item->daysLeft()<0?'text-red-600':'text-slate-500' }}">{{ $item->daysLeft()<0?abs($item->daysLeft()).' din pehle khatam':$item->daysLeft().' din baqi' }}</span>@endif</td>
<td class="td"><span class="rounded-full px-2 py-1 text-xs font-bold {{ $item->statusKey()==='expired'?'bg-red-50 text-red-700':($item->statusKey()==='expiring_soon'?'bg-amber-50 text-amber-700':'bg-emerald-50 text-emerald-700') }}">{{ $item->statusLabel() }}</span></td>
<td class="td">{{ $item->claims_count }}</td>
<td class="td"><div class="actions">
<a href="{{ route('warranties.show',$item) }}" class="icon-btn" title="Warranty Card / Claims"><x-btn-icon name="eye"/></a>
<a href="{{ route('warranties.show',[$item,'print'=>'claim']) }}" class="icon-btn" title="Print Claim Invoice"><x-btn-icon name="photo"/></a>
@can('warranty.create')<a href="{{ route('warranties.edit',$item) }}" class="icon-btn" title="Edit"><x-btn-icon name="pencil"/></a>@endcan
@can('warranty.approve')<form method="POST" action="{{ route('warranties.destroy',$item) }}" onsubmit="return confirm('Warranty delete karen? Claims bhi delete ho jayenge.')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete"><x-btn-icon name="trash"/></button></form>@endcan
</div></td></tr>
@empty<tr><td colspan="9" class="td py-10 text-center text-slate-500">Koi warranty nahi mili. Add Warranty se pehli warranty register karen.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-200 p-4">{{ $items->links() }}</div></div>
</div>
@endsection
