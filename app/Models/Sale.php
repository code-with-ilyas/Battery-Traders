<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Sale extends Model {
 protected $fillable=['customer_id','user_id','invoice_no','sale_date','price_type','subtotal','discount','exchange_value','total','paid_amount','payment_method','note'];
 protected $casts=['sale_date'=>'date','subtotal'=>'decimal:2','discount'=>'decimal:2','exchange_value'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2'];
 public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function items(): HasMany { return $this->hasMany(SaleItem::class); }
 public function oldBattery(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(OldBattery::class); }
 public function remaining(): float { return round((float)$this->total-(float)$this->paid_amount,2); }
 public function customerName(): string { return $this->customer?->name ?? 'Walk-in Customer'; }
}
