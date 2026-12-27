<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CustomerPayment extends Model {
 protected $fillable=['customer_id','user_id','payment_date','amount','payment_method','note'];
 protected $casts=['payment_date'=>'date','amount'=>'decimal:2'];
 public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
