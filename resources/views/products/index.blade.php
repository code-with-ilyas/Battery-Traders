@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="index-page">
<div class="card overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
    <div><h2 class="font-bold text-[#071f4d]">Battery Products</h2><p class="text-sm text-slate-500">Sab battery products, price aur stock.</p></div>
    <div class="flex flex-wrap gap-2">
      <form method="GET" class="flex flex-wrap gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Name, model, SKU search..." class="input" style="width:16rem" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)">
        <select name="brand_id" class="input" style="width:10rem" onchange="this.form.submit()"><option value="">Sab Brands</option>@foreach($brands as $b)<option value="{{ $b->id }}" @selected(request('brand_id')==$b->id)>{{ $b->name }}</option>@endforeach</select>
        <select name="category_id" class="input" style="width:10rem" onchange="this.form.submit()"><option value="">Sab Categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
        <select name="filter" class="input" style="width:9rem" onchange="this.form.submit()"><option value="">Sab Stock</option><option value="low" @selected(request('filter')==='low')>Low Stock</option></select>
      </form>
      @can('products.create')<a href="{{ route('products.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus" /> Add Product</a>@endcan
    </div>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Product</th><th class="th">Brand / Category</th><th class="th">Ah / Volt</th><th class="th"><span class="block text-center leading-tight">Prices</span><span class="block text-center text-[11px] font-semibold leading-tight text-slate-500">P / R / W</span></th><th class="th">Stock</th><th class="th text-right">Actions</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($products as $product)
      <tr class="hover:bg-slate-50">
        <td class="td">{{ $products->firstItem() + $loop->index }}</td>
        <td class="td"><x-image-thumb :url="$product->imageUrl()" :alt="$product->name" /></td>
        <td class="td font-semibold text-slate-900">{{ $product->name }}<span class="block text-xs font-normal text-slate-500">{{ $product->model }} · {{ $product->type }} · {{ $product->sku }}</span></td>
        <td class="td">{{ $product->brand->name }}<span class="block text-xs text-slate-500">{{ $product->category->name }}</span></td>
        <td class="td">{{ $product->ampere_ah ? rtrim(rtrim(number_format($product->ampere_ah,2,'.',''),'0'),'.').' Ah' : '—' }} / {{ $product->voltage ? rtrim(rtrim(number_format($product->voltage,2,'.',''),'0'),'.').'V' : '—' }}</td>
                <td class="td">Rs {{ number_format($product->purchase_price) }} / <b>{{ number_format($product->retail_price) }}</b> / {{ number_format($product->wholesale_price) }}</td>
        <td class="td"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $product->is_low_stock ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $product->current_stock }}{{ $product->is_low_stock ? ' Low' : '' }}</span></td>
                <td class="td"><div class="actions">
          <a href="{{ route('products.show', $product) }}" class="icon-btn" title="View" aria-label="View Product"><x-btn-icon name="eye" /></a>
          @can('products.edit')<a href="{{ route('products.edit', $product) }}" class="icon-btn" title="Edit" aria-label="Edit Product"><x-btn-icon name="pencil" /></a>@endcan
          @can('products.delete')<form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Product delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete" aria-label="Delete Product"><x-btn-icon name="trash" /></button></form>@endcan
        </div></td>
      </tr>
    @empty<tr><td colspan="8" class="td py-10 text-center text-slate-500">Koi product nahi mila. Pehle Brand/Category bana kar product add karen.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $products->links() }}</div>
</div>
</div>
@endsection
