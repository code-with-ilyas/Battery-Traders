<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Supplier extends Model {
 protected $fillable=['name','phone','whatsapp','address','image','opening_balance','is_active'];
 protected $casts=['is_active'=>'boolean','opening_balance'=>'decimal:2'];
 public function purchases(): HasMany { return $this->hasMany(Purchase::class)->latest('purchase_date')->latest('id'); }
 public function payments(): HasMany { return $this->hasMany(SupplierPayment::class)->latest('payment_date')->latest('id'); }
 public function totalPurchases(): float { return (float)$this->purchases()->sum('total'); }
 public function totalPaid(): float { return (float)$this->purchases()->sum('paid_amount') + (float)$this->payments()->sum('amount'); }
 public function balance(): float { return round((float)$this->opening_balance + $this->totalPurchases() - $this->totalPaid(), 2); }
 public function imageUrl(): ?string { return $this->image ? asset($this->image) : null; }
}
