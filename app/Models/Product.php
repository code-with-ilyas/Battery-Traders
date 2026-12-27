<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model {
 protected $fillable=['brand_id','category_id','name','model','type','ampere_ah','voltage','technology','specifications','sku','barcode','serial_tracking','purchase_price','retail_price','wholesale_price','min_stock','warranty_months','image','is_active','current_stock','damaged_stock','returned_stock'];
 protected $casts=['serial_tracking'=>'boolean','is_active'=>'boolean','purchase_price'=>'decimal:2','retail_price'=>'decimal:2','wholesale_price'=>'decimal:2'];
 public const TYPES=['Car','UPS / Inverter','Solar','Motorcycle','Truck / Commercial','Generator','Dry / Maintenance Free','Lithium','Other'];
 public const TECHNOLOGIES=['Lead Acid','AGM','Gel','Lithium','Tubular','Dry Charged','Other'];
 public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
 public function category(): BelongsTo { return $this->belongsTo(Category::class); }
 public function transactions(): HasMany { return $this->hasMany(InventoryTransaction::class)->latest(); }
 public function serials(): HasMany { return $this->hasMany(ProductSerial::class); }
 public function locationStocks(): HasMany { return $this->hasMany(ProductStockLocation::class); }
 public function getIsLowStockAttribute(): bool { return $this->is_active && $this->current_stock <= $this->min_stock; }
 public function imageUrl(): ?string { return $this->image ? asset($this->image) : null; }
}
