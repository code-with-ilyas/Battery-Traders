@extends('layouts.app')
@section('title', 'Inventory')
@section('content')
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
  @foreach([['Total Stock', $totalStock],['Stock Value', 'Rs '.number_format($stockValue)],['Low Stock Products', $lowCount],['Damaged', $damagedTotal],['Returned', $returnedTotal]] as [$label,$value])
  <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-extrabold text-[#071f4d]">{{ $value }}</p></div>
  @endforeach
</div>

@can('inventory.adjust')
<div class="mt-6 grid gap-5 xl:grid-cols-3">
  <div class="card p-5">
    <h3 class="font-bold text-[#071f4d]">Stock Entry</h3>
    <p class="text-sm text-slate-500">Opening, receiving, issuing, damaged, returned, adjustment ya physical count.</p>
    <form method="POST" action="{{ route('inventory.move') }}" class="mt-4 space-y-3">@csrf
      <select name="product_id" class="input" required><option value="">Product select karen</option>@foreach($allProducts as $p)<option value="{{ $p->id }}">{{ $p->brand->name }} — {{ $p->name }} ({{ $p->sku }}) Stock: {{ $p->current_stock }}</option>@endforeach</select>
      <div class="grid grid-cols-2 gap-3">
        <select name="type" class="input">
          <option value="receiving">Receiving (+)</option><option value="opening">Opening Stock (+)</option>
          <option value="issuing">Issuing (−)</option><option value="damaged">Damaged</option>
          <option value="returned">Returned (alag pool)</option><option value="adjustment">Adjustment (+/−)</option>
          <option value="physical">Physical Count (total likhen)</option>
        </select>
        <input type="number" name="quantity" placeholder="Quantity" class="input" required>
      </div>
      <select name="stock_location_id" class="input"><option value="">Main Shop (default)</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select>
      <input name="note" placeholder="Note / reason" class="input">
      <label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="allow_negative" value="1" class="h-4 w-4 accent-red-600"> Negative stock allow karen (sirf authorized)</label>
      <button class="btn-primary w-full">Save Stock Entry</button>
    </form>
  </div>
  @can('inventory.transfer')
  <div class="card p-5">
    <h3 class="font-bold text-[#071f4d]">Stock Transfer</h3>
    <p class="text-sm text-slate-500">Ek location se doosri location stock bhejen.</p>
    <form method="POST" action="{{ route('inventory.transfer') }}" class="mt-4 space-y-3">@csrf
      <select name="product_id" class="input" required><option value="">Product select karen</option>@foreach($allProducts as $p)<option value="{{ $p->id }}">{{ $p->brand->name }} — {{ $p->name }} ({{ $p->sku }})</option>@endforeach</select>
      <div class="grid grid-cols-2 gap-3">
        <select name="from_location_id" class="input" required><option value="">From</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select>
        <select name="to_location_id" class="input" required><option value="">To</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select>
      </div>
      <input type="number" name="quantity" min="1" placeholder="Quantity" class="input" required>
      <input name="note" placeholder="Note" class="input">
      <button class="btn-navy w-full">Transfer Karo</button>
    </form>
  </div>
  @endcan
  <div class="card p-5">
    <h3 class="font-bold text-[#071f4d]">Stock Locations</h3>
    <ul class="mt-3 space-y-2 text-sm">@foreach($locations as $l)<li class="flex justify-between rounded-xl bg-slate-50 px-3 py-2"><span class="font-semibold">{{ $l->name }}</span><span class="text-emerald-700 font-bold">{{ $l->is_active ? 'Active' : 'Inactive' }}</span></li>@endforeach</ul>
    <form method="POST" action="{{ route('inventory.locations.store') }}" class="mt-4 flex gap-2">@csrf
      <input name="name" placeholder="Nayi location (e.g. Godown 2)" class="input" required><button class="btn-primary">Add</button>
    </form>
  </div>
</div>
@endcan

<div class="card mt-6 overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
    <div><h2 class="font-bold text-[#071f4d]">Current Stock</h2><p class="text-sm text-slate-500">Har product ka stock, location aur value.</p></div>
    <form method="GET" class="flex flex-wrap gap-2">
      <input name="search" value="{{ request('search') }}" placeholder="Product, SKU, barcode search..." class="input w-64" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)">
      <select name="filter" class="input w-44" onchange="this.form.submit()">
        <option value="">Sab</option><option value="low" @selected(request('filter')==='low')>Low Stock</option>
        <option value="damaged" @selected(request('filter')==='damaged')>Damaged</option>
        <option value="returned" @selected(request('filter')==='returned')>Returned</option>
      </select>
    </form>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Product</th><th class="th">Locations</th><th class="th">Stock</th><th class="th">Min</th><th class="th">Damaged</th><th class="th">Returned</th><th class="th">Value</th><th class="th text-right">Ledger</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($products as $product)
      <tr class="hover:bg-slate-50">
        <td class="td">{{ $products->firstItem() + $loop->index }}</td>
        <td class="td font-semibold text-slate-900">{{ $product->brand->name }} — {{ $product->name }}<span class="block text-xs font-normal text-slate-500">{{ $product->sku }} · {{ $product->category->name }}</span></td>
        <td class="td">@forelse($product->locationStocks as $ls)<span class="mr-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold">{{ $ls->location->name }}: {{ $ls->quantity }}</span>@empty — @endforelse</td>
        <td class="td"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $product->is_low_stock ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $product->current_stock }}{{ $product->is_low_stock ? ' Low' : '' }}</span></td>
        <td class="td">{{ $product->min_stock }}</td><td class="td">{{ $product->damaged_stock }}</td><td class="td">{{ $product->returned_stock }}</td>
        <td class="td font-semibold">Rs {{ number_format($product->current_stock * $product->purchase_price) }}</td>
        <td class="td text-right"><a href="{{ route('products.show', $product) }}" class="btn-light px-3 py-1.5">Ledger</a></td>
      </tr>
    @empty<tr><td colspan="9" class="td py-10 text-center text-slate-500">Koi product nahi mila.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $products->links() }}</div>
</div>

<div class="card mt-6 overflow-hidden">
  <div class="border-b border-slate-200 p-5"><h3 class="font-bold text-[#071f4d]">Stock History (sab products)</h3></div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Product</th><th class="th">Type</th><th class="th">Location</th><th class="th">Qty</th><th class="th">Stock After</th><th class="th">Note</th><th class="th">By</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($history as $tx)
      <tr><td class="td">{{ $history->firstItem() + $loop->index }}</td><td class="td">{{ $tx->created_at->format('d-m-Y h:i A') }}</td>
      <td class="td font-semibold">{{ $tx->product->name }}</td><td class="td">{{ ucwords(str_replace('_',' ', $tx->type)) }}</td>
      <td class="td">{{ $tx->location?->name ?: '—' }}</td>
      <td class="td font-bold {{ $tx->quantity < 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}</td>
      <td class="td">{{ $tx->stock_after }}</td><td class="td">{{ $tx->note ?: '—' }}</td><td class="td">{{ $tx->user?->name ?: '—' }}</td></tr>
    @empty<tr><td colspan="9" class="td py-8 text-center text-slate-500">Abhi koi stock history nahi.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $history->links() }}</div>
</div>
@endsection
