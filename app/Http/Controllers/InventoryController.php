<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Simple one-shop inventory: stock dekho, add karo, kam karo, set karo. */
class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['brand', 'category'])
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('sku', 'like', '%'.$request->search.'%')
                ->orWhere('barcode', 'like', '%'.$request->search.'%')
                ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%'.$request->search.'%'))
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$request->search.'%'))))
            ->when($request->filter === 'low', fn ($q) => $q->where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock'))
            ->orderBy('name')->paginate(100)->withQueryString();

        return view('inventory.index', [
            'products' => $products,
            'history' => InventoryTransaction::with(['product', 'user'])->latest()->paginate(100, ['*'], 'history_page'),
            'allProducts' => Product::with('brand')->where('is_active', true)->orderBy('name')->get(),
            'totalStock' => (int) Product::sum('current_stock'),
            'stockValue' => (float) Product::selectRaw('SUM(current_stock*purchase_price) as v')->value('v'),
            'lowCount' => Product::where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock')->count(),
        ]);
    }

    public function move(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', Rule::in(['add', 'remove', 'set'])],
            'quantity' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $inventory->move(
            Product::findOrFail($data['product_id']),
            $data['type'],
            (int) $data['quantity'],
            $data['note'] ?? null,
            $request->user(),
        );

        return back()->with('success', 'Stock update ho gaya hai.');
    }
}
