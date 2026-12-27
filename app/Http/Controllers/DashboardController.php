<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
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
            'lowStock' => Product::with('brand')->where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock')->orderBy('current_stock')->limit(10)->get(),
        ]);
    }
}
