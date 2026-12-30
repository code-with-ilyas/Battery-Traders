
@php $bankParts=array_filter([\App\Models\Setting::bankName(), \App\Models\Setting::bankAccountTitle() ? 'Account Title: '.\App\Models\Setting::bankAccountTitle() : '', \App\Models\Setting::bankIban() ? 'IBAN: '.\App\Models\Setting::bankIban() : '] ); @endphp@if($bankParts)<div class="inv-bank"><b>{{ implode(' | ', $bankParts) }}</b></div>@endif
<div class="inv-foot">
 <div class="sign">Authorized Signature</div>
 <div class="inv-note">نوٹ: برائے مہربانی مال اور وارنٹی کارڈ ڈیل کے مطابق پورا چیک کر لیں۔ بعد میں کوئی کلیم نہ ہوگا۔ وارنٹی کمپنی کی پالیسی کے مطابق ہوگی، کمپنی سے ریجیکٹ ہونے پر ہماری کوئی ذمہ داری نہ ہوگی۔</div>
 <div class="sign">Official Our Stamp</div>
</div>
