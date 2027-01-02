<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\SupplierPayment;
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
            'todayExpense' => (float) Expense::whereDate('expense_date', today())->sum('amount'),
            'todayNetCash' => round(
                (float) Sale::whereDate('sale_date', today())->sum('paid_amount')
                + (float) CustomerPayment::whereDate('payment_date', today())->sum('amount')
                + (float) OldBattery::whereDate('sold_date', today())->sum('sold_amount')
                - (float) Purchase::whereDate('purchase_date', today())->sum('paid_amount')
                - (float) SupplierPayment::whereDate('payment_date', today())->sum('amount')
                - (float) Expense::whereDate('expense_date', today())->sum('amount'), 2),
            'supplierPayable' => Supplier::all()->sum(fn ($s) => max($s->balance(), 0)),
            'receivable' => Customer::all()->sum(fn ($c) => max($c->balance(), 0)),
            'todayCashMila' => round((float) Sale::whereDate('sale_date', today())->sum('paid_amount') + (float) CustomerPayment::whereDate('payment_date', today())->sum('amount'), 2),
            'todayBaqayaBana' => round(Sale::whereDate('sale_date', today())->get()->sum(fn ($s) => max((float) $s->total - (float) $s->paid_amount, 0)), 2),
            'cashTrend' => collect(range(6, 0))->map(function ($daysAgo) {
                $day = today()->subDays($daysAgo);
                return ['label' => $day->format('D'), 'value' => round(
                    (float) Sale::whereDate('sale_date', $day)->sum('paid_amount')
                    + (float) CustomerPayment::whereDate('payment_date', $day)->sum('amount')
                    + (float) OldBattery::whereDate('sold_date', $day)->sum('sold_amount')
                    - (float) Purchase::whereDate('purchase_date', $day)->sum('paid_amount')
                    - (float) SupplierPayment::whereDate('payment_date', $day)->sum('amount')
                    - (float) Expense::whereDate('expense_date', $day)->sum('amount'), 2)];
            }),
            'stockByType' => Product::with('category')->get()->groupBy(fn ($pr) => $pr->category?->name ?? ($pr->type ?: 'Other'))->map(fn ($g) => (int) $g->sum('current_stock'))->filter(fn ($v) => $v > 0)->sortDesc(),
            'recentSales' => Sale::latest('id')->limit(3)->get(),
            'lowStock' => Product::with('brand')->where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock')->orderBy('current_stock')->limit(10)->get(),
        ]);
    }
}
