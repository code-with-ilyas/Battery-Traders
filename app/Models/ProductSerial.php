<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ProductSerial extends Model {
 protected $fillable=['product_id','serial_number','status','note'];
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
