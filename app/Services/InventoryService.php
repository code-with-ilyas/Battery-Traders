<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductStockLocation;
use App\Models\StockAdjustment;
use App\Models\StockLocation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /**
     * Types: opening, receiving (+), issuing (-), damaged (current->damaged),
     * returned (returned pool +), adjustment (signed), physical (set counted).
     */
    public function move(Product $product, string $type, int $quantity, ?StockLocation $location = null, ?string $note = null, ?User $user = null, bool $allowNegative = false, ?string $reference = null): InventoryTransaction
    {
        return DB::transaction(function () use ($product, $type, $quantity, $location, $note, $user, $allowNegative, $reference) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $location ??= StockLocation::main();

            $delta = match ($type) {
                'opening', 'receiving', 'returned' => abs($quantity),
                'issuing', 'damaged' => -abs($quantity),
                'adjustment' => $quantity,
                'physical' => $quantity - $product->current_stock,
                default => throw ValidationException::withMessages(['type' => 'Stock type sahi nahi hai.']),
            };

            if ($type === 'returned') {
                // Customer-returned batteries go to the separate returned pool, not sellable stock.
                $product->returned_stock += abs($quantity);
                $product->save();
                return $this->record($product, $location, $user, $type, abs($quantity), $note, $reference);
            }

            $newStock = $product->current_stock + $delta;
            if ($newStock < 0 && ! $allowNegative) {
                throw ValidationException::withMessages(['quantity' => 'Stock negative nahi ho sakta. Mojooda stock: '.$product->current_stock]);
            }

            $locStock = ProductStockLocation::firstOrCreate(
                ['product_id' => $product->id, 'stock_location_id' => $location->id],
                ['quantity' => 0]
            );
            if ($locStock->quantity + $delta < 0 && ! $allowNegative && $type !== 'physical') {
                throw ValidationException::withMessages(['quantity' => $location->name.' mein itna stock nahi hai. Mojooda: '.$locStock->quantity]);
            }

            if ($type === 'physical') {
                // Rebalance: counted total lives at the counted location.
                ProductStockLocation::where('product_id', $product->id)
                    ->where('stock_location_id', '!=', $location->id)->update(['quantity' => 0]);
                $locStock->quantity = max(0, $quantity);
            } else {
                $locStock->quantity += $delta;
            }
            $locStock->save();

            $product->current_stock = $newStock;
            if ($type === 'damaged') {
                $product->damaged_stock += abs($quantity);
            }
            $product->save();

            if (in_array($type, ['adjustment', 'physical', 'damaged'], true)) {
                StockAdjustment::create([
                    'product_id' => $product->id, 'user_id' => $user?->id,
                    'type' => $type, 'quantity' => $delta, 'reason' => $note,
                ]);
            }

            return $this->record($product, $location, $user, $type, $delta, $note, $reference);
        });
    }

    public function transfer(Product $product, StockLocation $from, StockLocation $to, int $quantity, ?string $note = null, ?User $user = null): void
    {
        if ($from->id === $to->id) {
            throw ValidationException::withMessages(['to_location_id' => 'From aur To location alag honi chahiye.']);
        }
        DB::transaction(function () use ($product, $from, $to, $quantity, $note, $user) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $qty = abs($quantity);
            $fromStock = ProductStockLocation::firstOrCreate(
                ['product_id' => $product->id, 'stock_location_id' => $from->id], ['quantity' => 0]);
            if ($fromStock->quantity < $qty) {
                throw ValidationException::withMessages(['quantity' => $from->name.' mein itna stock nahi hai. Mojooda: '.$fromStock->quantity]);
            }
            $toStock = ProductStockLocation::firstOrCreate(
                ['product_id' => $product->id, 'stock_location_id' => $to->id], ['quantity' => 0]);
            $fromStock->decrement('quantity', $qty);
            $toStock->increment('quantity', $qty);
            $this->record($product, $from, $user, 'transfer_out', -$qty, $note ?: ('Transfer to '.$to->name));
            $this->record($product, $to, $user, 'transfer_in', $qty, $note ?: ('Transfer from '.$from->name));
        });
    }

    private function record(Product $product, ?StockLocation $location, ?User $user, string $type, int $quantity, ?string $note, ?string $reference = null): InventoryTransaction
    {
        return InventoryTransaction::create([
            'product_id' => $product->id,
            'stock_location_id' => $location?->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $quantity,
            'stock_after' => $product->current_stock,
            'reference' => $reference,
            'note' => $note,
        ]);
    }
}
