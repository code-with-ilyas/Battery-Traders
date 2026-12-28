<?php
namespace App\Support;
class AmountInWords {
 public static function make(float $amount): string {
  $n=(int)round(abs($amount));
  if($n===0) return 'Zero';
  $ones=['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
  $tens=['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
  $below=function($x) use($ones,$tens){
   if($x<20) return $ones[$x];
   if($x<100) return trim($tens[intdiv($x,10)].' '.$ones[$x%10]);
   return trim($ones[intdiv($x,100)].' Hundred '.($x%100?self::make($x%100):''));
  };
  $parts=[];
  foreach([[10000000,'Crore'],[100000,'Lakh'],[1000,'Thousand']] as [$v,$label]){
   if($n>=$v){ $parts[]=$below(intdiv($n,$v)).' '.$label; $n%=$v; }
  }
  if($n>0) $parts[]=$below($n);
  return trim(implode(' ',$parts));
 }
}
