@extends('layouts.app')
@section('title', $item->exists ? 'Edit Brand' : 'Add Brand')
@section('content')
<div class="card mx-auto max-w-xl p-6">
  <h2 class="font-bold text-[#071f4d]">{{ $item->exists ? 'Edit Brand' : 'Add Brand' }}</h2>
  <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('brands.update', $item) : route('brands.store') }}" class="mt-5 space-y-4">
    @csrf @if($item->exists)@method('PUT')@endif
    <div><label class="label">Brand Name *</label><input name="name" value="{{ old('name', $item->name) }}" class="input" required></div>
    <div><label class="label">Description</label><input name="description" value="{{ old('description', $item->description) }}" class="input"></div>
    <x-image-field label="Brand Image" :url="$item->imageUrl()" :alt="$item->name" fit="contain" />
    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true)) class="h-4 w-4 accent-emerald-600"> Active</label>
    <div class="flex gap-2 pt-2"><button class="btn-primary btn-sm"><x-btn-icon name="check" /> Save</button><a href="{{ route('brands.index') }}" class="btn-light btn-sm"><x-btn-icon name="x" /> Cancel</a></div>
  </form>
</div>
@endsection
