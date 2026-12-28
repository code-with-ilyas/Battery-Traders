@extends('layouts.app') @section('title','Cash Book') @section('content')
<div class="index-page">
<div class="card mb-5 p-5"><div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-bold text-[#071f4d]">Cash Book — Din Ka Hisaab</h2><p class="text-sm text-slate-500">Date select karen, us din ka cash in, cash out aur net cash asal records se khud ayega.</p></div>
<form method="GET" class="flex gap-2"><input type="date" name="date" value="{{ $date->toDateString() }}" class="input w-44" onchange="this.form.submit()"><a href="{{ route('cash-book.index') }}" class="btn-light btn-sm">Aaj</a></form></div></div>
<div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Cash In ({{ $date->format('d-m-Y') }})</p><p class="mt-1 text-3xl font-extrabold text-emerald-700">Rs {{ number_format($cashIn) }}</p><p class="mt-1 text-xs text-slate-500">Sale received Rs {{ number_format($saleReceived) }} • Customer payments Rs {{ number_format($customerPayments) }} • Old battery sold Rs {{ number_format($oldBatterySold) }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Cash Out</p><p class="mt-1 text-3xl font-extrabold text-red-600">Rs {{ number_format($cashOut) }}</p><p class="mt-1 text-xs text-slate-500">Purchase paid Rs {{ number_format($purchasePaid) }} • Supplier payments Rs {{ number_format($supplierPayments) }} • Expenses Rs {{ number_format($expenses) }}</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Net Cash</p><p class="mt-1 text-3xl font-extrabold {{ $netCash<0?'text-red-600':'text-[#071f4d]' }}">Rs {{ number_format($netCash) }}</p><p class="mt-1 text-xs text-slate-500">Cash In − Cash Out</p></div>
<div class="card p-5"><p class="text-sm font-semibold text-slate-500">Udhaar Hisaab</p><p class="mt-1 text-lg font-extrabold text-emerald-700">Customer Receivable: Rs {{ number_format($receivable) }}</p><p class="text-lg font-extrabold text-red-600">Supplier Payable: Rs {{ number_format($payable) }}</p></div>
</div>
<div class="card overflow-hidden"><div class="border-b border-slate-200 p-5"><h2 class="font-bold text-[#071f4d]">{{ $date->format('d-m-Y') }} ki entries</h2></div>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Type</th><th class="th">Detail</th><th class="th text-right">Cash In</th><th class="th text-right">Cash Out</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($entries as $e)<tr class="hover:bg-slate-50"><td class="td">{{ $loop->iteration }}</td><td class="td font-semibold">{{ $e['type'] }}</td><td class="td">{{ $e['detail'] }}</td>
<td class="td text-right font-bold text-emerald-700">{{ $e['in']>0?'Rs '.number_format($e['in']):'—' }}</td>
<td class="td text-right font-bold text-red-600">{{ $e['out']>0?'Rs '.number_format($e['out']):'—' }}</td></tr>
@empty<tr><td colspan="5" class="td py-10 text-center text-slate-500">Is date par koi cash entry nahi hai.</td></tr>@endforelse
</tbody><tfoot class="bg-slate-50 font-extrabold"><tr><td class="td" colspan="3">Total</td><td class="td text-right text-emerald-700">Rs {{ number_format($cashIn) }}</td><td class="td text-right text-red-600">Rs {{ number_format($cashOut) }}</td></tr>
<tr><td class="td" colspan="3">Net Cash</td><td class="td text-right {{ $netCash<0?'text-red-600':'text-[#071f4d]' }}" colspan="2">Rs {{ number_format($netCash) }}</td></tr></tfoot></table></div></div>
</div>
@endsection
