# Sanan Battery Traders — Architecture

Laravel 13, MySQL (Laragon), Blade + Tailwind CSS 4, Spatie Laravel Permission.
Timezone Asia/Karachi, currency PKR, date format DD-MM-YYYY, English UI.
Theme: dark navy (#071f4d) + emerald green. Logo: Logo 10 (SBT monogram), `public/images/logo.svg`.

## Phases
1. Architecture, database design, authentication, roles & permissions, public homepage. ← current
2. Main layout polish + business dashboard (real figures).
3. Products, brands, categories, inventory.
4. Suppliers, purchases, purchase returns.
5. Customers, POS, sales, sales returns.
6. Old battery exchange.
7. Warranty.
8. Expenses, payments, double-entry accounting.
9. Reports, analytics, PDF/Excel/print exports.
10. Settings, security, final testing.

## Database plan (tables created phase by phase)
users, roles/permissions (Spatie), settings, activity_logs,
brands, categories, products, product_serials,
inventory_transactions, stock_adjustments,
suppliers, purchases, purchase_items, purchase_returns, purchase_return_items,
customers, sales, sale_items, sale_returns, sale_return_items,
battery_exchanges, exchange_items, old_batteries,
warranty_records, warranty_claims,
expense_categories, expenses,
accounts, journal_entries, journal_entry_lines, payments.

Rules: foreign keys + indexes, money as decimal(12,2) / integer paisa where noted,
DB transactions for sales/purchases/returns/exchanges, no negative stock,
no duplicate invoice numbers, server-side totals, live search, 100 records/page.

## Roles
Super Admin (all), Manager, Salesman, Accountant, Storekeeper.
Permissions are defined in `app/Support/Permissions.php` and seeded idempotently.
Registration is closed; only Super Admin/Manager create users.
Super Admin is seeded from `.env` (`SUPER_ADMIN_*`); demo users only with
`SEED_DEMO=true` outside production.
