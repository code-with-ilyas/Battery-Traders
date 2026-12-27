<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class InventoryTransaction extends Model {
 protected $fillable=['product_id','stock_location_id','user_id','type','quantity','stock_after','reference','note'];
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
 public function location(): BelongsTo { return $this->belongsTo(StockLocation::class,'stock_location_id'); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
