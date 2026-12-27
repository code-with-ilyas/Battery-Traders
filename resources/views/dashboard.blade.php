@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="overflow-hidden rounded-3xl bg-gradient-to-r from-[#071f4d] to-emerald-800 p-6 text-white shadow-sm sm:p-8">
  <p class="text-sm font-medium text-emerald-300">{{ now()->format('l, d-m-Y') }}</p>
  <h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">Welcome, {{ auth()->user()->name }}</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">{{ $company }} ka system tayyar ho raha hai. Products, inventory, suppliers, purchases aur POS sales tayyar hain — old battery exchange, warranty, expenses aur cash book bhi tayyar hai.</p>
</div>
<div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
  @foreach([['Today Sale','Rs '.number_format($todaySales),'🧾'],['Total Products',$productsCount,'🔋'],['Total Stock',$totalStock,'📦'],['Stock Value','Rs '.number_format($stockValue),'💰'],['Customer Receivable','Rs '.number_format($receivable),'👥'],['Old Battery Stock',$oldStockQty,'♻️'],['Old Stock Value','Rs '.number_format($oldStockValue),'🔋'],['Low Stock Products',$lowStock->count(),'⚠️'],['Active Warranty',$activeWarranty,'🛡️'],['Expiring Soon Warranty',$expiringSoonWarranty,'⏳'],['Pending Claims',$pendingClaims,'📋'],['Today Expense','Rs '.number_format($todayExpense),'🧾'],['Today Net Cash','Rs '.number_format($todayNetCash),'💵'],['Supplier Payable','Rs '.number_format($supplierPayable),'🏭']] as [$label,$value,$icon])
  <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><span class="text-xl">{{ $icon }}</span></div>
  <p class="mt-2 text-3xl font-extrabold text-[#071f4d]">{{ $value }}</p></div>
  @endforeach
</div>

@if($lowStock->isNotEmpty())
<div class="card mt-6 p-6">
  <h3 class="font-bold text-[#071f4d]">Low Stock Alert</h3>
  <ul class="mt-3 divide-y divide-slate-100 text-sm">
    @foreach($lowStock as $p)<li class="flex justify-between py-2"><span>{{ $p->brand->name }} — {{ $p->name }} ({{ $p->sku }})</span><b class="text-red-600">Stock: {{ $p->current_stock }} / Min: {{ $p->min_stock }}</b></li>@endforeach
  </ul>
  @can('inventory.view')<a href="{{ route('inventory.index', ['filter'=>'low']) }}" class="btn-primary mt-4">Inventory dekhen</a>@endcan
</div>
@endif
<div class="card mt-6 p-6">
  <h3 class="font-bold text-[#071f4d]">Aap ka Role</h3>
  <p class="mt-2 text-sm text-slate-600">{{ auth()->user()->getRoleNames()->join(', ') }} — aap ko sirf wohi pages nazar ayenge jin ki permission aap ke role ko hai.</p>
  <div class="mt-4 flex flex-wrap gap-2">
    @can('products.view')<a href="{{ route('products.index') }}" class="btn-primary">Products dekhen</a>@endcan
    @can('inventory.view')<a href="{{ route('inventory.index') }}" class="btn-light">Inventory</a>@endcan
    @can('users.view')<a href="{{ route('users.index') }}" class="btn-light">Users dekhen</a>@endcan
    @can('roles.view')<a href="{{ route('roles.index') }}" class="btn-light">Roles & Permissions</a>@endcan
    <a href="{{ route('home') }}" class="btn-light">Homepage</a>
  </div>
</div>
@endsection
