<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class SupplierPayment extends Model {
 protected $fillable=['supplier_id','user_id','payment_date','amount','payment_method','note'];
 protected $casts=['payment_date'=>'date','amount'=>'decimal:2'];
 public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
