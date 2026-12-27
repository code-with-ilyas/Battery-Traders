<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class WarrantyClaim extends Model {
 protected $fillable=['warranty_id','user_id','claim_date','problem','status','replacement_detail','resolution_note'];
 protected $casts=['claim_date'=>'date'];
 public const STATUSES=['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','replaced'=>'Replaced'];
 public function warranty(): BelongsTo { return $this->belongsTo(Warranty::class); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function statusLabel(): string { return self::STATUSES[$this->status] ?? ucfirst((string)$this->status); }
}
