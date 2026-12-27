@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="grid gap-5 lg:grid-cols-3">
  <div class="card p-6">
    @if($product->imageUrl())<img src="{{ $product->imageUrl() }}" class="mb-4 h-40 w-full rounded-2xl object-cover" alt="{{ $product->name }}">@endif
    <h2 class="text-xl font-extrabold text-[#071f4d]">{{ $product->name }}</h2>
    <p class="text-sm text-slate-500">{{ $product->brand->name }} · {{ $product->category->name }} · {{ $product->model }}</p>
    <dl class="mt-4 space-y-2 text-sm">
      <div class="flex justify-between"><dt class="text-slate-500">SKU / Barcode</dt><dd class="font-bold">{{ $product->sku }} {{ $product->barcode ? '/ '.$product->barcode : '' }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Type / Technology</dt><dd class="font-bold">{{ $product->type }} · {{ $product->technology ?: '—' }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Ah / Voltage</dt><dd class="font-bold">{{ $product->ampere_ah ?: '—' }} / {{ $product->voltage ?: '—' }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Purchase / Retail / Wholesale</dt><dd class="font-bold">Rs {{ number_format($product->purchase_price) }} / {{ number_format($product->retail_price) }} / {{ number_format($product->wholesale_price) }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Current Stock</dt><dd class="font-extrabold {{ $product->is_low_stock ? 'text-red-600' : 'text-emerald-700' }}">{{ $product->current_stock }}{{ $product->is_low_stock ? ' (Low)' : '' }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Damaged / Returned</dt><dd class="font-bold">{{ $product->damaged_stock }} / {{ $product->returned_stock }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Stock Value (Purchase)</dt><dd class="font-bold">Rs {{ number_format($product->current_stock * $product->purchase_price) }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Warranty</dt><dd class="font-bold">{{ $product->warranty_months }} months</dd></div>
    </dl>
    @if($product->specifications)<p class="mt-4 text-sm text-slate-600">{{ $product->specifications }}</p>@endif
    <div class="mt-5 flex gap-2"><a href="{{ route('products.index') }}" class="btn-light">Back</a>@can('products.edit')<a href="{{ route('products.edit', $product) }}" class="btn-primary">Edit</a>@endcan
      @can('products.delete')<form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Product delete karen?')">@csrf @method('DELETE')<button class="btn-light text-red-600">Delete</button></form>@endcan</div>
    <h3 class="mt-6 font-bold text-[#071f4d]">Location Stock</h3>
    <ul class="mt-2 space-y-1 text-sm">@forelse($product->locationStocks as $ls)<li class="flex justify-between"><span>{{ $ls->location->name }}</span><b>{{ $ls->quantity }}</b></li>@empty<li class="text-slate-500">Abhi koi stock nahi.</li>@endforelse</ul>
  </div>
  <div class="space-y-5 lg:col-span-2">
    <div class="card overflow-hidden">
      <div class="border-b border-slate-200 p-5"><h3 class="font-bold text-[#071f4d]">Stock Ledger (History)</h3></div>
      <div class="overflow-x-auto"><table class="w-full">
        <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Type</th><th class="th">Location</th><th class="th">Qty</th><th class="th">Stock After</th><th class="th">Note</th><th class="th">By</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($transactions as $tx)
          <tr><td class="td">{{ $transactions->firstItem() + $loop->index }}</td><td class="td">{{ $tx->created_at->format('d-m-Y h:i A') }}</td>
          <td class="td font-semibold">{{ ucwords(str_replace('_',' ', $tx->type)) }}</td><td class="td">{{ $tx->location?->name ?: '—' }}</td>
          <td class="td font-bold {{ $tx->quantity < 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}</td>
          <td class="td">{{ $tx->stock_after }}</td><td class="td">{{ $tx->note ?: '—' }}</td><td class="td">{{ $tx->user?->name ?: '—' }}</td></tr>
        @empty<tr><td colspan="8" class="td py-8 text-center text-slate-500">Abhi koi stock entry nahi.</td></tr>@endforelse
        </tbody></table></div>
      <div class="border-t border-slate-200 p-4">{{ $transactions->links() }}</div>
    </div>
    <div class="card p-5">
      <h3 class="font-bold text-[#071f4d]">Serial Numbers</h3>
      @can('inventory.adjust')
      <form method="POST" action="{{ route('products.serials.store', $product) }}" class="mt-3 flex flex-wrap gap-2">@csrf
        <input name="serial_number" placeholder="Serial number likhen" class="input w-64" required>
        <select name="status" class="input w-40"><option value="in_stock">In Stock</option><option value="sold">Sold</option><option value="damaged">Damaged</option><option value="returned">Returned</option></select>
        <button class="btn-primary">Add Serial</button>
      </form>
      @endcan
      <div class="mt-4 overflow-x-auto"><table class="w-full">
        <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Serial</th><th class="th">Status</th><th class="th text-right">Change</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($product->serials as $serial)
          <tr><td class="td">{{ $loop->iteration }}</td><td class="td font-semibold">{{ $serial->serial_number }}</td><td class="td">{{ ucwords(str_replace('_',' ', $serial->status)) }}</td>
          <td class="td"><form method="POST" action="{{ route('serials.update', $serial) }}" class="flex justify-end gap-2">@csrf @method('PUT')
            <select name="status" class="input w-36 py-1.5">@foreach(['in_stock','sold','damaged','returned'] as $st)<option value="{{ $st }}" @selected($serial->status===$st)>{{ ucwords(str_replace('_',' ', $st)) }}</option>@endforeach</select>
            <button class="btn-light px-3 py-1.5">Save</button></form></td></tr>
        @empty<tr><td colspan="4" class="td py-6 text-center text-slate-500">Koi serial number nahi.</td></tr>@endforelse
        </tbody></table></div>
    </div>
  </div>
</div>
@endsection
