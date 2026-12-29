@extends('layouts.app') @section('title',$item->exists?'Edit Customer':'Add Customer') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $item->exists?'Edit Customer':'Add Customer' }}</h2><p class="form-sub">Customer ki maloomat — sab ek hi screen par</p></div><div class="form-actions"><a href="{{ route('customers.index') }}" class="btn-cancel-red">Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save</button></div></div>

<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('customers.update',$item):route('customers.store') }}" id="mainForm" class="form-card form-grid form-cols-3">@csrf @if($item->exists)@method('PUT')@endif
<div><label class="label">Customer Name *</label><input name="name" value="{{ old('name',$item->name) }}" class="input" required></div>
<div class="grid gap-4 sm:grid-cols-2"><div><label class="label">Phone</label><input name="phone" value="{{ old('phone',$item->phone) }}" class="input"></div><div><label class="label">WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp',$item->whatsapp) }}" class="input"></div></div>
<div class="form-span-2"><label class="label">Address</label><input name="address" value="{{ old('address',$item->address) }}" class="input"></div>
<div><label class="label">Opening Balance — pehle se lena hai (Rs)</label><input type="number" step="0.01" min="0" name="opening_balance" value="{{ old('opening_balance',$item->opening_balance??0) }}" class="input"></div>
<x-image-field class="form-span-2" label="Customer Image" :url="$item->imageUrl()" :alt="$item->name" fit="contain"/>
<label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->exists?$item->is_active:true)) class="h-4 w-4 accent-emerald-600"> Active</label>
<div class="form-span-all" style="display:flex;gap:8px;justify-content:flex-end;border-top:1px solid #e2e8f0;padding-top:12px"><a href="{{ route('customers.index') }}" class="btn-cancel-red">Cancel</a><button type="submit" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save</button></div>
</form></div>
@endsection
