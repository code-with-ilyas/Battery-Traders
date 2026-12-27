<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Simple one-shop stock. Sirf teen kaam:
 *  - add:    stock barhao (+)
 *  - remove: stock kam karo (-), negative kabhi nahi
 *  - set:    total stock itna kar do (count ke baad)
 * 'opening' bhi add hai lekin history mein Opening Stock likha jata hai.
 */
class InventoryService
{
    public function move(Product $product, string $type, int $quantity, ?string $note = null, ?User $user = null, ?string $reference = null): InventoryTransaction
    {
        // Purane naam bhi chal jayen taake purana code/history na toote.
        $type = match ($type) {
            'receiving' => 'add',
            'issuing' => 'remove',
            'physical' => 'set',
            default => $type,
        };

        if (! in_array($type, ['opening', 'add', 'remove', 'set'], true)) {
            throw ValidationException::withMessages(['type' => 'Stock type sahi nahi hai.']);
        }
        if ($type === 'set' ? $quantity < 0 : $quantity < 1) {
            throw ValidationException::withMessages(['quantity' => 'Quantity sahi likhen.']);
        }

        return DB::transaction(function () use ($product, $type, $quantity, $note, $user, $reference) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            $delta = match ($type) {
                'opening', 'add' => $quantity,
                'remove' => -$quantity,
                'set' => $quantity - $product->current_stock,
            };

            $newStock = $product->current_stock + $delta;
            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Itna stock nahi hai. Mojooda stock: '.$product->current_stock,
                ]);
            }

            $product->current_stock = $newStock;
            $product->save();

            return InventoryTransaction::create([
                'product_id' => $product->id,
                'user_id' => $user?->id,
                'type' => $type,
                'quantity' => $delta,
                'stock_after' => $product->current_stock,
                'reference' => $reference,
                'note' => $note,
            ]);
        });
    }
}
