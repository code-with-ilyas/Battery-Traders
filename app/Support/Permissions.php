<?php

namespace App\Support;

class Permissions
{
    public static function all(): array
    {
        return [
            'dashboard.view',
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'brands.view', 'brands.create', 'brands.edit', 'brands.delete',
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            'inventory.view', 'inventory.adjust',
            'purchases.view', 'purchases.create', 'purchases.edit', 'purchases.delete', 'purchases.return',
            'sales.view', 'sales.create', 'sales.edit', 'sales.delete', 'sales.return',
            'exchanges.view', 'exchanges.create', 'exchanges.edit', 'exchanges.delete',
            'warranty.view', 'warranty.create', 'warranty.claim', 'warranty.approve',
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete', 'customers.payment',
            'suppliers.view', 'suppliers.create', 'suppliers.edit', 'suppliers.delete', 'suppliers.payment',
            'expenses.view', 'expenses.create', 'expenses.edit', 'expenses.delete',
            'accounting.view', 'accounting.create', 'accounting.edit',
            'reports.view', 'reports.export',
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'roles.view', 'roles.edit',
            'settings.view', 'settings.edit',
            'backup.manage',
        ];
    }

    public static function roles(): array
    {
        $all = self::all();

        return [
            'Super Admin' => $all,
            'Manager' => array_values(array_diff($all, [
                'users.delete', 'roles.edit', 'settings.edit', 'backup.manage',
            ])),
            'Salesman' => [
                'dashboard.view',
                'products.view', 'brands.view', 'categories.view', 'inventory.view',
                'sales.view', 'sales.create', 'sales.return',
                'exchanges.view', 'exchanges.create',
                'warranty.view', 'warranty.create', 'warranty.claim',
                'customers.view', 'customers.create', 'customers.edit', 'customers.payment',
            ],
            'Accountant' => [
                'dashboard.view',
                'sales.view', 'purchases.view',
                'customers.view', 'customers.payment',
                'suppliers.view', 'suppliers.payment',
                'expenses.view', 'expenses.create', 'expenses.edit', 'expenses.delete',
                'accounting.view', 'accounting.create', 'accounting.edit',
                'reports.view', 'reports.export',
            ],
            'Storekeeper' => [
                'dashboard.view',
                'products.view', 'products.create', 'products.edit', 'brands.view', 'brands.create', 'brands.edit', 'categories.view', 'categories.create', 'categories.edit',
                'inventory.view', 'inventory.adjust',
                'purchases.view',
                'warranty.view',
            ],
        ];
    }
}
