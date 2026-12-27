<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OldBattery extends Model {
 protected $fillable=['sale_id','customer_id','user_id','received_date','brand_name','model','condition','plates','weight','quantity','exchange_value','image','status','sold_amount','sold_date','sold_note','note'];
 protected $casts=['received_date'=>'date','sold_date'=>'date','weight'=>'decimal:2','exchange_value'=>'decimal:2','sold_amount'=>'decimal:2','quantity'=>'integer'];
 public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
 public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function isSold(): bool { return $this->status==='sold'; }
 public function profit(): ?float { return $this->sold_amount===null?null:round((float)$this->sold_amount-(float)$this->exchange_value,2); }
 public function displayName(): string { return trim(($this->brand_name?:'Old Battery').' '.($this->model?:'')); }
 public function imageUrl(): ?string { return $this->image?asset($this->image):null; }
}
