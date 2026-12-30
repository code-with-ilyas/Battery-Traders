@extends('layouts.app')
@section('title', 'Inventory')
@section('content')
<style>
  .inv-page{max-width:1180px;margin:0 auto}
  .inv-title{font-size:30px;font-weight:900;color:#0b2a4a;line-height:1.15}
  .inv-sub{color:#64748b;font-size:14px;margin:4px 0 18px}
  .inv-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px}
  .inv-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 8px 22px rgba(7,31,77,.06);margin-bottom:16px}
  .inv-grid .inv-card{margin-bottom:0}
  .inv-card-head{background:#0b2a4a;color:#fff;font-weight:800;font-size:15px;padding:12px 18px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
  .inv-card-body{padding:16px 18px}
  .inv-stat{display:flex;align-items:baseline;gap:14px;flex-wrap:wrap}
  .inv-stat-value{font-size:28px;font-weight:900;color:#0b2a4a;line-height:1.1}
  .inv-stat-note{color:#64748b;font-size:13px}
  .inv-form{display:grid;grid-template-columns:2fr 1.2fr .8fr 1.2fr auto;gap:14px;align-items:end}
  .inv-form>div{min-width:0}
  .inv-form .input,.inv-form .search-select .ss-input{height:44px;border-radius:10px;font-size:14px}
  .inv-form .inv-btn{height:44px}
  .inv-form label{font-weight:800;color:#64748b;font-size:13px;display:block}
  .inv-form .input{width:100%;margin-top:6px}
  .inv-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border-radius:10px;padding:11px 30px;font-size:14px;font-weight:800;text-decoration:none;border:1px solid #059669;background:#059669;color:#fff;cursor:pointer;white-space:nowrap}
  .inv-btn:hover{background:#047857;color:#fff}
  .inv-search{display:flex;flex-wrap:wrap;gap:10px;align-items:center;flex:1;justify-content:flex-end;min-width:0}
  .inv-search .input,.inv-search .search-select .ss-input{height:42px;border-radius:10px;padding:8px 14px;font-size:14px}
  .inv-search>input[name=search]{flex:1 1 260px;max-width:430px;min-width:200px}
  .inv-search .search-select{flex:0 1 190px;width:190px}
  .inv-search .search-select .ss-input{width:100%}
  .inv-table-wrap{overflow-x:auto;padding:14px 18px 6px}
  .inv-table{width:100%;border-collapse:collapse;font-size:14px}
  .inv-table thead th{background:#0b2a4a;color:#fff;text-align:left;padding:11px 14px;font-weight:800;white-space:nowrap}
  .inv-table thead th:first-child{border-radius:10px 0 0 10px}
  .inv-table thead th:last-child{border-radius:0 10px 10px 0;text-align:right}
  .inv-table tbody td{padding:10px 14px;border-bottom:1px solid #eef2f7;color:#334155;vertical-align:middle}
  .inv-table tbody tr:nth-child(even){background:#f4f8fc}
  .inv-table tbody td:last-child{text-align:right;white-space:nowrap}
  .inv-pill{display:inline-block;border-radius:999px;padding:4px 12px;font-size:12px;font-weight:800;white-space:nowrap}
  .inv-pill-ok{background:#d1fae5;color:#065f46}
  .inv-pill-low{background:#fee2e2;color:#b91c1c}
  .inv-pagination{border-top:1px solid #eef2f7;padding:14px 18px}
  @media (max-width:900px){.inv-grid{grid-template-columns:1fr}.inv-form{grid-template-columns:1fr}.inv-search{justify-content:stretch}.inv-search>input[name=search]{max-width:none;flex:1 1 100%}.inv-search .search-select{flex:1 1 100%;width:100%}}
</style>
<div class="inv-page">
  <h2 class="inv-title">Inventory</h2>
  <p class="inv-sub">Stock add / kam / set — simple one shop hisaab</p>

  <div class="inv-grid">
    @foreach([['Total Stock', $totalStock, 'batteries in shop'],['Stock Value', 'Rs '.number_format($stockValue), 'purchase price par'],['Low Stock Products', $lowCount, 'dobara mangwayen']] as [$label,$value,$note])
    <div class="inv-card">
      <div class="inv-card-head">{{ $label }}</div>
      <div class="inv-card-body"><div class="inv-stat"><span class="inv-stat-value">{{ $value }}</span><span class="inv-stat-note">{{ $note }}</span></div></div>
    </div>
    @endforeach
  </div>

  @can('inventory.adjust')
  <div class="inv-card">
    <div class="inv-card-head">Stock Update</div>
    <div class="inv-card-body">
      <form method="POST" action="{{ route('inventory.move') }}" class="inv-form">@csrf
        <div><label for="inv-product">Product</label>
          <select id="inv-product" name="product_id" class="input" required>
            <option value="">Product select karen</option>
            @foreach($allProducts as $p)<option value="{{ $p->id }}">{{ $p->brand->name }} — {{ $p->name }} (Stock: {{ $p->current_stock }})</option>@endforeach
          </select>
        </div>
        <div><label for="inv-type">Type</label>
          <select id="inv-type" name="type" class="input">
            <option value="add">Stock Add (+)</option>
            <option value="remove">Stock Kam (−)</option>
            <option value="set">Stock Set (total likhen)</option>
          </select>
        </div>
        <div><label for="inv-quantity">Quantity</label>
          <input id="inv-quantity" type="number" name="quantity" min="0" placeholder="Quantity" class="input" required>
        </div>
        <div><label for="inv-note">Note</label>
          <input id="inv-note" name="note" placeholder="Note (optional)" class="input">
        </div>
        <button class="inv-btn"><x-btn-icon name="check" /> Save</button>
      </form>
    </div>
  </div>
  @endcan

  <div class="inv-card">
    <div class="inv-card-head">
      <span>Current Stock</span>
      <form method="GET" class="inv-search">
        <input name="search" value="{{ request('search') }}" placeholder="Product, brand, category search..." class="input" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)">
        <select name="filter" class="input" onchange="this.form.submit()">
          <option value="">Sab Products</option>
          <option value="low" @selected(request('filter')==='low')>Low Stock</option>
        </select>
      </form>
    </div>
    <div class="inv-table-wrap"><table class="inv-table">
      <thead><tr><th>S.No</th><th>Image</th><th>Product</th><th>Brand / Category</th><th>Stock</th><th>Min Stock</th><th>Stock Value</th><th>History</th></tr></thead>
      <tbody>
      @forelse($products as $product)
        <tr>
          <td>{{ $products->firstItem() + $loop->index }}</td>
          <td><x-image-thumb :url="$product->imageUrl()" :alt="$product->name" /></td>
          <td class="font-semibold text-slate-900">{{ $product->name }}<span class="block text-xs font-normal text-slate-500">{{ $product->sku }}</span></td>
          <td>{{ $product->brand->name }}<span class="block text-xs text-slate-500">{{ $product->category->name }}</span></td>
          <td><span class="inv-pill {{ $product->is_low_stock ? 'inv-pill-low' : 'inv-pill-ok' }}">{{ $product->current_stock }}{{ $product->is_low_stock ? ' Low' : '' }}</span></td>
          <td>{{ $product->min_stock }}</td>
          <td class="font-semibold">Rs {{ number_format($product->current_stock * $product->purchase_price) }}</td>
          <td><div class="actions"><a href="{{ route('products.show', $product) }}" class="icon-btn" title="History" aria-label="History {{ $product->name }}"><x-btn-icon name="clock" /></a></div></td>
        </tr>
      @empty<tr><td colspan="8" class="py-10 text-center text-slate-500">Koi product nahi mila.</td></tr>@endforelse
      </tbody></table></div>
    <div class="inv-pagination">{{ $products->links() }}</div>
  </div>

  <div class="inv-card">
    <div class="inv-card-head">Stock History</div>
    <div class="inv-table-wrap"><table class="inv-table">
      <thead><tr><th>S.No</th><th>Date</th><th>Product</th><th>Type</th><th>Qty</th><th>Stock After</th><th>Note</th><th>By</th></tr></thead>
      <tbody>
      @forelse($history as $tx)
        <tr><td>{{ $history->firstItem() + $loop->index }}</td><td>{{ $tx->created_at->format('d-m-Y h:i A') }}</td>
        <td class="font-semibold">{{ $tx->product->name }}</td><td>{{ $tx->label() }}</td>
        <td class="font-bold {{ $tx->quantity < 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}</td>
        <td>{{ $tx->stock_after }}</td><td>{{ $tx->note ?: '—' }}</td><td>{{ $tx->user?->name ?: '—' }}</td></tr>
      @empty<tr><td colspan="8" class="py-8 text-center text-slate-500">Abhi koi stock history nahi.</td></tr>@endforelse
      </tbody></table></div>
    <div class="inv-pagination">{{ $history->links() }}</div>
  </div>
</div>
@endsection
