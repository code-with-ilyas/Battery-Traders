<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Warranty extends Model {
 protected $fillable=['customer_id','product_id','sale_id','user_id','customer_name','customer_phone','brand_name','model','invoice_no','serial_no','purchase_date','warranty_months','expiry_date','image','note'];
 protected $casts=['purchase_date'=>'date','expiry_date'=>'date','warranty_months'=>'integer'];
 public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
 public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function claims(): HasMany { return $this->hasMany(WarrantyClaim::class)->latest('claim_date')->latest('id'); }
 public function statusKey(): string {
  if(!$this->expiry_date) return 'active';
  if($this->expiry_date->lt(today())) return 'expired';
  if($this->expiry_date->lte(today()->addDays(30))) return 'expiring_soon';
  return 'active';
 }
 public function statusLabel(): string { return ['active'=>'Active','expired'=>'Expired','expiring_soon'=>'Expiring Soon'][$this->statusKey()]; }
 public function daysLeft(): ?int { return $this->expiry_date ? (int) today()->diffInDays($this->expiry_date,false) : null; }
 public function displayCustomer(): string { return $this->customer?->name ?? ($this->customer_name ?: 'Walk-in Customer'); }
 public function displayPhone(): ?string { return $this->customer?->phone ?? $this->customer_phone; }
 public function displayProduct(): string {
  if($this->product){ $brand=$this->product->brand?->name; $name=$this->product->name; $prefix=($brand && stripos($name,$brand)!==0)?$brand.' ':''; $model=($this->product->model && stripos($name,$this->product->model)===false)?' '.$this->product->model:''; return trim($prefix.$name.$model); }
  return trim(($this->brand_name ?: 'Battery').' '.($this->model ?: ''));
 }
 public function imageUrl(): ?string { return $this->image ? asset($this->image) : ($this->product?->imageUrl()); }
}
