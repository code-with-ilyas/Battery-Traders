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
 /** WhatsApp number international format mein (92...), warna null. */
 public function whatsappNumber(): ?string {
  $n=preg_replace('/\D+/','',(string)($this->whatsapp ?: $this->phone));
  if(!$n) return null;
  if(str_starts_with($n,'00')) $n=substr($n,2);
  if(str_starts_with($n,'0')) $n='92'.substr($n,1);
  return strlen($n)>=10 ? $n : null;
 }
 /** Ledger hisaab WhatsApp par bhejne ka ready link (message ready, send admin karega). */
 public function whatsappLedgerUrl(): ?string {
  $n=$this->whatsappNumber(); if(!$n) return null;
  $balance=$this->balance();
  $lines=[
   'Assalamualaikum '.$this->name.' sahib,',
   Setting::softwareName().' ki taraf se aap ka hisaab:',
   'Total Sale: Rs '.number_format($this->totalSales()),
   'Jama (Paid): Rs '.number_format($this->totalPaid()),
   $balance>0 ? 'Baqaya (Udhar): Rs '.number_format($balance) : 'Baqaya: Rs 0 — hisaab clear hai, shukriya.',
  ];
  if($balance>0) $lines[]='Meharbani karke baqaya jama karwa dein. Shukriya.';
  return 'https://wa.me/'.$n.'?text='.rawurlencode(implode("\n",$lines));
 }
}
