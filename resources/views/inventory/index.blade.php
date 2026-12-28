@extends('layouts.app')
@section('title', 'Inventory')
@section('content')
<div class="index-page">
<div class="grid gap-5" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
  @foreach([['Total Stock', $totalStock],['Stock Value', 'Rs '.number_format($stockValue)],['Low Stock Products', $lowCount]] as [$label,$value])
  <div class="card p-5"><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-extrabold text-[#071f4d]">{{ $value }}</p></div>
  @endforeach
</div>

@can('inventory.adjust')
<div class="card mt-6 p-5">
  <h3 class="font-bold text-[#071f4d]">Stock Update</h3>
  <p class="text-sm text-slate-500">Product select karen, stock add karen, kam karen, ya total set karen.</p>
  <form method="POST" action="{{ route('inventory.move') }}" class="mt-4 grid gap-3 sm:grid-cols-2">@csrf
    <select name="product_id" class="input sm:col-span-2" required>
      <option value="">Product select karen</option>
      @foreach($allProducts as $p)<option value="{{ $p->id }}">{{ $p->brand->name }} — {{ $p->name }} (Stock: {{ $p->current_stock }})</option>@endforeach
    </select>
    <select name="type" class="input">
      <option value="add">Stock Add (+)</option>
      <option value="remove">Stock Kam (−)</option>
      <option value="set">Stock Set (total likhen)</option>
    </select>
    <input type="number" name="quantity" min="0" placeholder="Quantity" class="input" required>
    <button class="btn-primary btn-sm"><x-btn-icon name="check" /> Save</button>
    <input name="note" placeholder="Note (optional)" class="input">
  </form>
</div>
@endcan

<div class="card mt-6 overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
    <div><h2 class="font-bold text-[#071f4d]">Current Stock</h2><p class="text-sm text-slate-500">Har product ka mojooda stock.</p></div>
    <form method="GET" class="flex flex-wrap gap-2">
      <input name="search" value="{{ request('search') }}" placeholder="Product, brand, category search..." class="input w-64" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)">
      <select name="filter" class="input w-44" onchange="this.form.submit()">
        <option value="">Sab Products</option>
        <option value="low" @selected(request('filter')==='low')>Low Stock</option>
      </select>
    </form>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Product</th><th class="th">Brand / Category</th><th class="th">Stock</th><th class="th">Min Stock</th><th class="th">Stock Value</th><th class="th text-right">History</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($products as $product)
      <tr class="hover:bg-slate-50">
        <td class="td">{{ $products->firstItem() + $loop->index }}</td>
        <td class="td"><x-image-thumb :url="$product->imageUrl()" :alt="$product->name" /></td>
        <td class="td font-semibold text-slate-900">{{ $product->name }}<span class="block text-xs font-normal text-slate-500">{{ $product->sku }}</span></td>
        <td class="td">{{ $product->brand->name }}<span class="block text-xs text-slate-500">{{ $product->category->name }}</span></td>
        <td class="td"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $product->is_low_stock ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $product->current_stock }}{{ $product->is_low_stock ? ' Low' : '' }}</span></td>
        <td class="td">{{ $product->min_stock }}</td>
        <td class="td font-semibold">Rs {{ number_format($product->current_stock * $product->purchase_price) }}</td>
        <td class="td"><div class="actions"><a href="{{ route('products.show', $product) }}" class="icon-btn" title="History" aria-label="History {{ $product->name }}"><x-btn-icon name="clock" /></a></div></td>
      </tr>
    @empty<tr><td colspan="8" class="td py-10 text-center text-slate-500">Koi product nahi mila.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $products->links() }}</div>
</div>

<div class="card mt-6 overflow-hidden">
  <div class="border-b border-slate-200 p-5"><h3 class="font-bold text-[#071f4d]">Stock History</h3></div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Product</th><th class="th">Type</th><th class="th">Qty</th><th class="th">Stock After</th><th class="th">Note</th><th class="th">By</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($history as $tx)
      <tr><td class="td">{{ $history->firstItem() + $loop->index }}</td><td class="td">{{ $tx->created_at->format('d-m-Y h:i A') }}</td>
      <td class="td font-semibold">{{ $tx->product->name }}</td><td class="td">{{ $tx->label() }}</td>
      <td class="td font-bold {{ $tx->quantity < 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}</td>
      <td class="td">{{ $tx->stock_after }}</td><td class="td">{{ $tx->note ?: '—' }}</td><td class="td">{{ $tx->user?->name ?: '—' }}</td></tr>
    @empty<tr><td colspan="8" class="td py-8 text-center text-slate-500">Abhi koi stock history nahi.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $history->links() }}</div>
</div>
</div>
@endsection
