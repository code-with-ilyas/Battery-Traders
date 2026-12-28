@extends('layouts.app') @section('title',$item->exists?'Edit Old Battery':'Add Old Battery') @section('content')
<div class="form-page">
<div class="form-head"><div><h2 class="form-title">{{ $item->exists?'Edit Old Battery':'Add Old Battery' }}</h2><p class="form-sub">Purani battery jo shop par pehle se pari hai, woh yahan add karen.</p></div><div class="form-actions"><a href="{{ route('old-batteries.index') }}" class="btn-cancel-red"><x-btn-icon name="x"/> Cancel</a><button type="submit" form="mainForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save</button></div></div>

<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('old-batteries.update',$item):route('old-batteries.store') }}" id="mainForm" class="form-card form-grid form-cols-3">@csrf @if($item->exists)@method('PUT')@endif
<div class="grid gap-4 sm:grid-cols-2"><div><label class="label">Brand</label><input name="brand_name" value="{{ old('brand_name',$item->brand_name) }}" class="input" placeholder="Osaka / Phoenix / AGS"></div>
<div><label class="label">Model</label><input name="model" value="{{ old('model',$item->model) }}" class="input"></div></div>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Condition *</label><select name="condition" class="input">@foreach(['Good','Used','Weak','Dead','Damaged'] as $c)<option @selected(old('condition',$item->condition)===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Plates</label><input name="plates" value="{{ old('plates',$item->plates) }}" class="input" placeholder="13 Plates"></div>
<div><label class="label">Weight (kg)</label><input type="number" step="0.01" min="0" name="weight" value="{{ old('weight',$item->weight) }}" class="input"></div></div>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="label">Quantity *</label><input type="number" min="1" name="quantity" value="{{ old('quantity',$item->quantity??1) }}" class="input" required></div>
<div><label class="label">Value (Rs) *</label><input type="number" step="0.01" min="0" name="exchange_value" value="{{ old('exchange_value',$item->exchange_value??0) }}" class="input" required></div>
<div><label class="label">Date *</label><input type="date" name="received_date" value="{{ old('received_date',$item->received_date?->toDateString()??now()->toDateString()) }}" class="input" required></div></div>
<div class="form-span-2"><label class="label">Customer (agar maloom ho)</label><select name="customer_id" class="input"><option value="">Walk-in / Maloom nahi</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id',$item->customer_id)==$c->id)>{{ $c->name }}{{ $c->phone?' — '.$c->phone:'' }}</option>@endforeach</select></div>
<x-image-field class="form-span-2" label="Old Battery Image" :url="$item->imageUrl()" :alt="$item->displayName()"/>
<div><label class="label">Note</label><input name="note" value="{{ old('note',$item->note) }}" class="input"></div>
</form></div>
@endsection
