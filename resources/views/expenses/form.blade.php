@extends('layouts.app') @section('title',$item->exists?'Edit Expense':'Add Expense') @section('content')
<div class="card mx-auto max-w-3xl p-6"><h2 class="font-bold text-[#071f4d]">{{ $item->exists?'Edit Expense':'Add Expense' }}</h2><p class="text-sm text-slate-500">Kharcha likhen — category, date aur amount lazmi hai. Receipt ki image bhi laga sakte hain.</p>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('expenses.update',$item):route('expenses.store') }}" class="mt-5 space-y-4">@csrf @if($item->exists)@method('PUT')@endif
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="label">Category *</label><select name="category" class="input" required>@foreach($categories as $c)<option @selected(old('category',$item->category)===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Title</label><input name="title" value="{{ old('title',$item->title) }}" class="input" placeholder="Masalan: December shop rent"></div>
</div>
<div class="grid gap-4 sm:grid-cols-3">
<div><label class="label">Date *</label><input type="date" name="expense_date" value="{{ old('expense_date',$item->expense_date?->toDateString()??now()->toDateString()) }}" class="input" required></div>
<div><label class="label">Amount (Rs) *</label><input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount',$item->amount) }}" class="input" placeholder="5000" required></div>
<div><label class="label">Payment Method</label><select name="payment_method" class="input">@foreach($methods as $m)<option @selected(old('payment_method',$item->payment_method)===$m)>{{ $m }}</option>@endforeach</select></div>
</div>
<x-image-field label="Receipt / Image" :url="$item->imageUrl()" :alt="$item->category"/>
<div><label class="label">Description</label><input name="description" value="{{ old('description',$item->description) }}" class="input" placeholder="Kharchay ki tafseel (agar hai)"></div>
<div class="flex gap-2 pt-2"><button class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Expense</button><a href="{{ route('expenses.index') }}" class="btn-light btn-sm"><x-btn-icon name="x"/> Cancel</a></div></form></div>
@endsection
