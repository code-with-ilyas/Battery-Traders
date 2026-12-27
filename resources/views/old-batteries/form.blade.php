@extends('layouts.app') @section('title',$item->exists?'Edit Old Battery':'Add Old Battery') @section('content')
<div class="card mx-auto max-w-2xl p-6"><h2 class="font-bold text-[#071f4d]">{{ $item->exists?'Edit Old Battery':'Add Old Battery' }}</h2><p class="text-sm text-slate-500">Purani battery jo shop par pehle se pari hai, woh yahan add karen.</p>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('old-batteries.update',$item):route('old-batteries.store') }}" class="mt-5 space-y-4">@csrf @if($item->exists)@method('PUT')@endif
<div class="grid gap-4 sm:grid-cols-2"><div><label class="label">Brand</label><input name="brand_name" value="{{ old('brand_name',$item->brand_name) }}" class="input" placeholder="Osaka / Phoenix / AGS"></div>
<div><label class="label">Model</label><input name="model" value="{{ old('model',$item->model) }}" class="input"></div></div>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Condition *</label><select name="condition" class="input">@foreach(['Good','Used','Weak','Dead','Damaged'] as $c)<option @selected(old('condition',$item->condition)===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Plates</label><input name="plates" value="{{ old('plates',$item->plates) }}" class="input" placeholder="13 Plates"></div>
<div><label class="label">Weight (kg)</label><input type="number" step="0.01" min="0" name="weight" value="{{ old('weight',$item->weight) }}" class="input"></div></div>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Quantity *</label><input type="number" min="1" name="quantity" value="{{ old('quantity',$item->quantity??1) }}" class="input" required></div>
<div><label class="label">Value (Rs) *</label><input type="number" step="0.01" min="0" name="exchange_value" value="{{ old('exchange_value',$item->exchange_value??0) }}" class="input" required></div>
<div><label class="label">Date *</label><input type="date" name="received_date" value="{{ old('received_date',$item->received_date?->toDateString()??now()->toDateString()) }}" class="input" required></div></div>
<div><label class="label">Customer (agar maloom ho)</label><select name="customer_id" class="input"><option value="">Walk-in / Maloom nahi</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id',$item->customer_id)==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }}</option>@endforeach</select></div>
<x-image-field label="Old Battery Image" :url="$item->imageUrl()" :alt="$item->displayName()"/>
<div><label class="label">Note</label><input name="note" value="{{ old('note',$item->note) }}" class="input"></div>
<div class="flex gap-2 pt-2"><button class="btn-primary btn-sm"><x-btn-icon name="check"/> Save</button><a href="{{ route('old-batteries.index') }}" class="btn-light btn-sm"><x-btn-icon name="x"/> Cancel</a></div></form></div>
@endsection
