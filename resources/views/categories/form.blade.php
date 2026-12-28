@extends('layouts.app')
@section('title', $item->exists ? 'Edit Category' : 'Add Category')
@section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $item->exists ? 'Edit Category' : 'Add Category' }}</h2><p class="form-sub">Category ki maloomat aur image — sab ek hi screen par</p></div><div class="form-actions"><a href="{{ route('categories.index') }}" class="btn-cancel-red"><x-btn-icon name="x" /> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check" /> Save</button></div></div>

  
  <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('categories.update', $item) : route('categories.store') }}" id="mainForm" class="form-card form-grid form-cols-2">
    @csrf @if($item->exists)@method('PUT')@endif
    <div><label class="label">Category Name *</label><input name="name" value="{{ old('name', $item->name) }}" class="input" required></div>
    <div><label class="label">Description</label><input name="description" value="{{ old('description', $item->description) }}" class="input"></div>
    <x-image-field class="form-span-2" label="Category Image" :url="$item->imageUrl()" :alt="$item->name" />
    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true)) class="h-4 w-4 accent-emerald-600"> Active</label>
    
  </form>
</div>
@endsection
