<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class InventoryTransaction extends Model {
 protected $fillable=['product_id','stock_location_id','user_id','type','quantity','stock_after','reference','note'];
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
 public function location(): BelongsTo { return $this->belongsTo(StockLocation::class,'stock_location_id'); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function label(): string { return match ($this->type) {
  'opening'=>'Opening Stock','add','receiving'=>'Stock Add','remove','issuing'=>'Stock Kam',
  'set','physical'=>'Stock Set','damaged'=>'Damaged','returned'=>'Returned',
  default=>ucwords(str_replace('_',' ',$this->type)) }; }
}
