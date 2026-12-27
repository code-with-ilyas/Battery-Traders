<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Customer extends Model {
 protected $fillable=['name','phone','whatsapp','address','image','opening_balance','is_active'];
 protected $casts=['is_active'=>'boolean','opening_balance'=>'decimal:2'];
 public function sales(): HasMany { return $this->hasMany(Sale::class)->latest('sale_date')->latest('id'); }
 public function payments(): HasMany { return $this->hasMany(CustomerPayment::class)->latest('payment_date')->latest('id'); }
 public function totalSales(): float { return (float)$this->sales()->sum('total'); }
 public function totalPaid(): float { return (float)$this->sales()->sum('paid_amount')+(float)$this->payments()->sum('amount'); }
 public function balance(): float { return round((float)$this->opening_balance+$this->totalSales()-$this->totalPaid(),2); }
 public function imageUrl(): ?string { return $this->image?asset($this->image):null; }
}
