<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Expense extends Model
{
 protected $fillable=['user_id','category','title','expense_date','amount','payment_method','description','image'];
 protected $casts=['expense_date'=>'date','amount'=>'decimal:2'];
 public const CATEGORIES=['Rent','Electricity','Salary','Transport','Loading / Unloading','Maintenance','Office','Other'];
 public const PAYMENT_METHODS=['Cash','Bank','JazzCash','Easypaisa','Other'];
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function imageUrl(): ?string { return $this->image?asset($this->image):null; }
}
