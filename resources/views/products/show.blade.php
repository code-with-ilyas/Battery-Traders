@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="show-page">
<div class="show-head"><div><h2 class="show-title">{{ $product->name }}</h2><p class="show-sub">{{ $product->brand->name }} · {{ $product->category->name }} · SKU {{ $product->sku }}</p></div><div class="form-actions"><a href="{{ route('products.index') }}" class="btn-light btn-sm"><x-btn-icon name="arrow-left" /> Back</a>@can('products.edit')<a href="{{ route('products.edit', $product) }}" class="btn-primary btn-sm"><x-btn-icon name="pencil" /> Edit</a>@endcan</div></div>
<div class="card show-body overflow-hidden">
  <div class="flex flex-wrap items-center gap-4 border-b border-slate-200 p-5">
    @if($product->imageUrl())<img src="{{ $product->imageUrl() }}" class="show-img" alt="{{ $product->name }}">@else<div class="show-img-empty"><x-btn-icon name="photo" /></div>@endif
    <div class="min-w-0 flex-1">
      <h2 class="text-xl font-extrabold text-[#071f4d]">{{ $product->name }}</h2>
      <p class="text-sm text-slate-500">{{ $product->brand->name }} · {{ $product->category->name }}{{ $product->model ? ' · '.$product->model : '' }}</p>
    </div>
    <span class="rounded-full px-3 py-1 text-sm font-bold {{ $product->is_low_stock ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">Current Stock: {{ $product->current_stock }}{{ $product->is_low_stock ? ' Low' : '' }}</span>
  </div>
  <div class="grid gap-x-10 gap-y-1 p-5 md:grid-cols-2">
    <table class="detail-table"><tbody>
      <tr><th>Brand</th><td>{{ $product->brand->name }}</td></tr>
      <tr><th>Category</th><td>{{ $product->category->name }}</td></tr>
      <tr><th>Model</th><td>{{ $product->model ?: '—' }}</td></tr>
      <tr><th>SKU</th><td>{{ $product->sku }}</td></tr>
      <tr><th>Type</th><td>{{ $product->type }}</td></tr>
      <tr><th>Technology</th><td>{{ $product->technology ?: '—' }}</td></tr>
      <tr><th>Ah / Voltage</th><td>{{ $product->ampere_ah ?: '—' }} / {{ $product->voltage ?: '—' }}</td></tr>
    </tbody></table>
    <table class="detail-table"><tbody>
      <tr><th>Purchase Price</th><td>Rs {{ number_format($product->purchase_price) }}</td></tr>
      <tr><th>Retail Price</th><td>Rs {{ number_format($product->retail_price) }}</td></tr>
      <tr><th>Wholesale Price</th><td>Rs {{ number_format($product->wholesale_price) }}</td></tr>
      <tr><th>Current Stock</th><td>{{ $product->current_stock }}{{ $product->is_low_stock ? ' (Low)' : '' }}</td></tr>
      <tr><th>Stock Value</th><td>Rs {{ number_format($product->current_stock * $product->purchase_price) }}</td></tr>
      <tr><th>Warranty</th><td>{{ $product->warranty_months }} months</td></tr>
      <tr><th>Status</th><td>{{ $product->is_active ? 'Active' : 'Inactive' }}</td></tr>
    </tbody></table>
  </div>
  @if($product->specifications)<div class="border-t border-slate-200 px-5 py-3 text-sm text-slate-600"><span class="font-semibold text-slate-500">Specifications:</span> {{ $product->specifications }}</div>@endif
  @can('products.delete')<div class="flex justify-end border-t border-slate-200 p-4"><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Product delete karen?')">@csrf @method('DELETE')<button class="btn-light btn-sm text-red-600"><x-btn-icon name="trash" /> Delete</button></form></div>@endcan
</div>
</div>
@endsection
