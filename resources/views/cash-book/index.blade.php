@extends('layouts.app') @section('title','Cash Book') @section('content')
<div class="scroll-page cashbook-page">
<div class="page-head"><div><h2>Cash Book</h2><p>Roz ka cash hisaab — Cash In, Cash Out, Net Cash</p></div><button type="button" onclick="window.print()" class="btn-primary no-print">Print A4</button></div>
<div class="pill-row no-print">
<a href="{{ route('cash-book.index',['period'=>'today']) }}" class="pill {{ $period==='today'?'active':'' }}">Today</a>
<a href="{{ route('cash-book.index',['period'=>'yesterday']) }}" class="pill {{ $period==='yesterday'?'active':'' }}">Yesterday</a>
<a href="{{ route('cash-book.index',['period'=>'week']) }}" class="pill {{ $period==='week'?'active':'' }}">This Week</a>
<a href="{{ route('cash-book.index',['period'=>'month']) }}" class="pill {{ $period==='month'?'active':'' }}">This Month</a>
</div>
<div class="filter-card no-print"><form method="GET" class="flex flex-wrap items-center gap-4">
<label class="flex items-center gap-2">Date <input type="date" name="date" value="{{ $date->toDateString() }}" class="input w-44" onchange="this.form.submit()"></label>
<span class="text-sm font-semibold text-slate-600">Day: {{ $date->format('l') }}@if($from->ne($to)) <span class="text-slate-400">({{ $from->format('d-m-Y') }} to {{ $to->format('d-m-Y') }})</span>@endif</span>
<input id="cash-search" placeholder="Live search..." class="input min-w-52 flex-1" oninput="cashFilter(this.value)">
</form></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<div class="stat-card"><p class="text-sm font-semibold text-slate-500">Cash In</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($cashIn) }}</p><p class="mt-1 text-xs text-slate-500">Sale received Rs {{ number_format($saleReceived) }} • Customer payments Rs {{ number_format($customerPayments) }} • Old battery sold Rs {{ number_format($oldBatterySold) }}</p></div>
<div class="stat-card navy"><p class="text-sm font-semibold text-slate-500">Cash Out</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($cashOut) }}</p><p class="mt-1 text-xs text-slate-500">Purchase paid Rs {{ number_format($purchasePaid) }} • Supplier payments Rs {{ number_format($supplierPayments) }} • Expenses Rs {{ number_format($expenses) }}</p></div>
<div class="stat-card"><p class="text-sm font-semibold text-slate-500">Net Cash</p><p class="mt-1 text-2xl font-extrabold {{ $netCash<0?'text-red-600':'text-[#0f172a]' }}">Rs {{ number_format($netCash) }}</p><p class="mt-1 text-xs text-slate-500">Cash In − Cash Out</p></div>
<div class="stat-card navy"><p class="text-sm font-semibold text-slate-500">Receivable / Payable</p><p class="mt-1 text-2xl font-extrabold text-[#0f172a]">Rs {{ number_format($receivable) }} / {{ number_format($payable) }}</p><p class="mt-1 text-xs text-slate-500">Customer Receivable lena hai / Supplier Payable dena hai</p></div>
</div>
<div class="table-card">
<div class="overflow-x-auto"><table class="w-full text-sm" id="cash-table"><thead><tr><th class="th">S.No</th><th class="th">Date</th><th class="th">Description</th><th class="th">Type</th><th class="th text-right">Cash In</th><th class="th text-right">Cash Out</th><th class="th text-right">Balance</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($entries as $e)<tr><td class="td">{{ $entries->firstItem()+$loop->index }}</td><td class="td font-semibold">{{ $e['date']?->format('d-m-Y') }}</td><td class="td">{{ $e['detail'] }}</td><td class="td font-semibold">{{ $e['type'] }}</td>
<td class="td text-right font-bold text-emerald-700">{{ $e['in']>0?'Rs '.number_format($e['in']):'—' }}</td>
<td class="td text-right font-bold text-red-600">{{ $e['out']>0?'Rs '.number_format($e['out']):'—' }}</td>
<td class="td text-right font-extrabold {{ $e['running']<0?'text-red-600':'text-[#0f172a]' }}">Rs {{ number_format($e['running']) }}</td></tr>
@empty<tr><td colspan="7" class="td py-10 text-center text-slate-500">Is date par koi cash entry nahi hai.</td></tr>@endforelse
</tbody><tfoot class="bg-slate-50 font-extrabold"><tr><td class="td" colspan="4">Total</td><td class="td text-right text-emerald-700">Rs {{ number_format($cashIn) }}</td><td class="td text-right text-red-600">Rs {{ number_format($cashOut) }}</td><td class="td text-right {{ $netCash<0?'text-red-600':'text-[#0f172a]' }}">Rs {{ number_format($netCash) }}</td></tr>
<tr><td class="td" colspan="4">Net Cash</td><td class="td text-right {{ $netCash<0?'text-red-600':'text-[#0f172a]' }}" colspan="3">Rs {{ number_format($netCash) }}</td></tr></tfoot></table></div><div class="no-print border-t border-slate-200 p-4">{{ $entries->links() }}</div></div>
</div>
<script>function cashFilter(q){q=q.toLowerCase();document.querySelectorAll('#cash-table tbody tr').forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';});}</script>
@endsection
