<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'company' => Setting::get('company_name', 'Sanan Battery Traders'),
            'usersCount' => User::count(),
            'rolesCount' => Role::count(),
            'permissionsCount' => Permission::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'productsCount' => Product::count(),
            'totalStock' => (int) Product::sum('current_stock'),
            'stockValue' => (float) Product::selectRaw('SUM(current_stock*purchase_price) as v')->value('v'),
            'todaySales' => (float) Sale::whereDate('sale_date', today())->sum('total'),
            'todaySalesCount' => Sale::whereDate('sale_date', today())->count(),
            'oldStockQty' => (int) OldBattery::where('status','in_stock')->sum('quantity'),
            'oldStockValue' => (float) OldBattery::where('status','in_stock')->sum('exchange_value'),
            'activeWarranty' => Warranty::whereDate('expiry_date', '>=', today())->count(),
            'expiringSoonWarranty' => Warranty::whereBetween('expiry_date', [today(), today()->addDays(30)])->count(),
            'pendingClaims' => WarrantyClaim::where('status','pending')->count(),
            'receivable' => Customer::all()->sum(fn ($c) => max($c->balance(), 0)),
            'lowStock' => Product::with('brand')->where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock')->orderBy('current_stock')->limit(10)->get(),
        ]);
    }
}
