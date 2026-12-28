@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="show-page">
<div class="show-head"><div><h2 class="show-title">{{ $product->name }}</h2><p class="show-sub">{{ $product->brand->name }} · {{ $product->category->name }} · SKU {{ $product->sku }}</p></div><div class="form-actions"><a href="{{ route('products.index') }}" class="btn-light btn-sm"><x-btn-icon name="arrow-left" /> Back</a>@can('products.edit')<a href="{{ route('products.edit', $product) }}" class="btn-primary btn-sm"><x-btn-icon name="pencil" /> Edit</a>@endcan</div></div>
<div class="grid gap-4 lg:grid-cols-3 show-body">
  <div class="card p-6">
    @if($product->imageUrl())<img src="{{ $product->imageUrl() }}" class="show-img mb-3" alt="{{ $product->name }}">@else<div class="show-img-empty mb-3"><x-btn-icon name="photo" /></div>@endif
    <h2 class="text-xl font-extrabold text-[#071f4d]">{{ $product->name }}</h2>
    <p class="text-sm text-slate-500">{{ $product->brand->name }} · {{ $product->category->name }} · {{ $product->model }}</p>
    <table class="detail-table mt-3"><tbody>
      <tr><th>SKU</th><td>{{ $product->sku }}</td></tr>
      <tr><th>Type / Technology</th><td>{{ $product->type }} · {{ $product->technology ?: '—' }}</td></tr>
      <tr><th>Ah / Voltage</th><td>{{ $product->ampere_ah ?: '—' }} / {{ $product->voltage ?: '—' }}</td></tr>
      <tr><th>Purchase / Retail / Wholesale</th><td>Rs {{ number_format($product->purchase_price) }} / {{ number_format($product->retail_price) }} / {{ number_format($product->wholesale_price) }}</td></tr>
      <tr><th>Current Stock</th><td>{{ $product->current_stock }}{{ $product->is_low_stock ? ' (Low)' : '' }}</td></tr>
      <tr><th>Stock Value (Purchase)</th><td>Rs {{ number_format($product->current_stock * $product->purchase_price) }}</td></tr>
      <tr><th>Warranty</th><td>{{ $product->warranty_months }} months</td></tr>
    </tbody></table>
    @if($product->specifications)<p class="mt-4 text-sm text-slate-600">{{ $product->specifications }}</p>@endif
    <div class="mt-5 flex gap-2"><a href="{{ route('products.index') }}" class="btn-light btn-sm"><x-btn-icon name="arrow-left" /> Back</a>@can('products.edit')<a href="{{ route('products.edit', $product) }}" class="btn-primary btn-sm"><x-btn-icon name="pencil" /> Edit</a>@endcan
      @can('products.delete')<form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Product delete karen?')">@csrf @method('DELETE')<button class="btn-light btn-sm text-red-600"><x-btn-icon name="trash" /> Delete</button></form>@endcan</div>
  </div>
  <div class="lg:col-span-2">
    <div class="card overflow-hidden">
      <div class="border-b border-slate-200 p-5"><h3 class="font-bold text-[#071f4d]">Stock History</h3></div>
      <div class="overflow-x-auto"><table class="w-full">
        <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Type</th><th class="th">Qty</th><th class="th">Stock After</th><th class="th">Note</th><th class="th">By</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($transactions as $tx)
          <tr><td class="td">{{ $transactions->firstItem() + $loop->index }}</td><td class="td">{{ $tx->created_at->format('d-m-Y h:i A') }}</td>
          <td class="td font-semibold">{{ $tx->label() }}</td>
          <td class="td font-bold {{ $tx->quantity < 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}</td>
          <td class="td">{{ $tx->stock_after }}</td><td class="td">{{ $tx->note ?: '—' }}</td><td class="td">{{ $tx->user?->name ?: '—' }}</td></tr>
        @empty<tr><td colspan="7" class="td py-8 text-center text-slate-500">Abhi koi stock entry nahi.</td></tr>@endforelse
        </tbody></table></div>
      <div class="border-t border-slate-200 p-4">{{ $transactions->links() }}</div>
    </div>
  </div>
</div>
</div>
@endsection
