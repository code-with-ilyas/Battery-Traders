<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockLocation extends Model {
 protected $fillable=['name','is_active'];
 protected $casts=['is_active'=>'boolean'];
 public static function main(): self { return static::firstOrCreate(['name'=>'Main Shop'],['is_active'=>true]); }
}
