@extends('layouts.app')
@section('title', $item->exists ? 'Edit Brand' : 'Add Brand')
@section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $item->exists ? 'Edit Brand' : 'Add Brand' }}</h2><p class="form-sub">Brand ki maloomat aur image — sab ek hi screen par</p></div><div class="form-actions"><a href="{{ route('brands.index') }}" class="btn-cancel-red"><x-btn-icon name="x" /> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check" /> Save</button></div></div>

  
  <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('brands.update', $item) : route('brands.store') }}" id="mainForm" class="form-card form-grid form-cols-2">
    @csrf @if($item->exists)@method('PUT')@endif
    <div><label class="label">Brand Name *</label><input name="name" value="{{ old('name', $item->name) }}" class="input" required></div>
    <div><label class="label">Description</label><input name="description" value="{{ old('description', $item->description) }}" class="input"></div>
    <x-image-field class="form-span-2" label="Brand Image" :url="$item->imageUrl()" :alt="$item->name" fit="contain" />
    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true)) class="h-4 w-4 accent-emerald-600"> Active</label>
    
  </form>
</div>
@endsection
