<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Purchase extends Model {
 protected $fillable=['supplier_id','user_id','invoice_no','purchase_date','subtotal','discount','other_charges','total','paid_amount','payment_method','note'];
 protected $casts=['purchase_date'=>'date','subtotal'=>'decimal:2','discount'=>'decimal:2','other_charges'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2'];
 public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function items(): HasMany { return $this->hasMany(PurchaseItem::class); }
 public function remaining(): float { return round((float)$this->total-(float)$this->paid_amount,2); }
}
