@extends('layouts.app')
@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h2><p class="form-sub">Naya product add karen — sare fields ek hi screen par, scroll nahi</p></div><div class="form-actions"><a href="{{ route('products.index') }}" class="btn-cancel-red"><x-btn-icon name="x" /> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check" /> Save Product</button></div></div>

  
  <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" id="mainForm" class="form-card form-grid form-cols-4">
    @csrf @if($product->exists)@method('PUT')@endif
    <div><label class="label">Product Name *</label><input name="name" value="{{ old('name', $product->name) }}" class="input" required></div>
    <div><label class="label">Model</label><input name="model" value="{{ old('model', $product->model) }}" class="input"></div>
    <div><label class="label">Brand *</label><select name="brand_id" class="input" required><option value="">Brand select karen</option>@foreach($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id)==$b->id)>{{ $b->name }}</option>@endforeach</select></div>
    <div><label class="label">Category *</label><select name="category_id" class="input" required><option value="">Category select karen</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div><label class="label">Battery Type *</label><select name="type" class="input">@foreach(\App\Models\Product::TYPES as $t)<option @selected(old('type', $product->type)===$t)>{{ $t }}</option>@endforeach</select></div>
    <div><label class="label">Technology</label><select name="technology" class="input"><option value="">Select karen</option>@foreach(\App\Models\Product::TECHNOLOGIES as $t)<option @selected(old('technology', $product->technology)===$t)>{{ $t }}</option>@endforeach</select></div>
    <div><label class="label">Ampere / Ah</label><input type="number" step="0.01" min="0" name="ampere_ah" value="{{ old('ampere_ah', $product->ampere_ah) }}" class="input"></div>
    <div><label class="label">Voltage</label><input type="number" step="0.01" min="0" name="voltage" value="{{ old('voltage', $product->voltage) }}" class="input"></div>
    <div><label class="label">SKU (khaali chorne par auto)</label><input name="sku" value="{{ old('sku', $product->sku) }}" class="input"></div>
    <div><label class="label">Barcode</label><input name="barcode" value="{{ old('barcode', $product->barcode) }}" class="input"></div>
    <div><label class="label">Purchase Price (Rs) *</label><input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" class="input" required></div>
    <div><label class="label">Retail Price (Rs) *</label><input type="number" step="0.01" min="0" name="retail_price" value="{{ old('retail_price', $product->retail_price) }}" class="input" required></div>
    <div><label class="label">Wholesale Price (Rs)</label><input type="number" step="0.01" min="0" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" class="input"></div>
    <div><label class="label">Minimum Stock Level</label><input type="number" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 0) }}" class="input"></div>
    <div><label class="label">Warranty (Months)</label><input type="number" min="0" name="warranty_months" value="{{ old('warranty_months', $product->warranty_months ?? 0) }}" class="input"></div>
    @unless($product->exists)<div><label class="label">Opening Stock</label><input type="number" min="0" name="opening_stock" value="{{ old('opening_stock', 0) }}" class="input"></div>@endunless
    <div class="form-span-3"><label class="label">Specifications</label><textarea name="specifications" rows="2" class="input">{{ old('specifications', $product->specifications) }}</textarea></div>
    <x-image-field label="Product Image" :url="$product->imageUrl()" :alt="$product->name" />
    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true)) class="h-4 w-4 accent-emerald-600"> Active</label>
    
  </form>
</div>
@endsection
