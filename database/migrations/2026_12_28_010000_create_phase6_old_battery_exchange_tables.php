<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  // Self-healing: purani skeleton table ho to sirf missing columns add hon, data safe rahe.
  if(!Schema::hasTable('old_batteries')) Schema::create('old_batteries',function(Blueprint $t){
   $t->id();
   $t->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->date('received_date')->nullable();
   $t->string('brand_name')->nullable();
   $t->string('model')->nullable();
   $t->string('condition')->default('Used');
   $t->string('plates')->nullable();
   $t->decimal('weight',10,2)->nullable();
   $t->unsignedInteger('quantity')->default(1);
   $t->decimal('exchange_value',14,2)->default(0);
   $t->string('image')->nullable();
   $t->string('status')->default('in_stock');
   $t->decimal('sold_amount',14,2)->nullable();
   $t->date('sold_date')->nullable();
   $t->string('sold_note')->nullable();
   $t->string('note')->nullable();
   $t->timestamps();
  });
  else {
   $cols=[
    'sale_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('sale_id')->nullable(),
    'customer_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('customer_id')->nullable(),
    'user_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('user_id')->nullable(),
    'received_date'=>fn(Blueprint $t)=>$t->date('received_date')->nullable(),
    'brand_name'=>fn(Blueprint $t)=>$t->string('brand_name')->nullable(),
    'model'=>fn(Blueprint $t)=>$t->string('model')->nullable(),
    'condition'=>fn(Blueprint $t)=>$t->string('condition')->default('Used'),
    'plates'=>fn(Blueprint $t)=>$t->string('plates')->nullable(),
    'weight'=>fn(Blueprint $t)=>$t->decimal('weight',10,2)->nullable(),
    'quantity'=>fn(Blueprint $t)=>$t->unsignedInteger('quantity')->default(1),
    'exchange_value'=>fn(Blueprint $t)=>$t->decimal('exchange_value',14,2)->default(0),
    'image'=>fn(Blueprint $t)=>$t->string('image')->nullable(),
    'status'=>fn(Blueprint $t)=>$t->string('status')->default('in_stock'),
    'sold_amount'=>fn(Blueprint $t)=>$t->decimal('sold_amount',14,2)->nullable(),
    'sold_date'=>fn(Blueprint $t)=>$t->date('sold_date')->nullable(),
    'sold_note'=>fn(Blueprint $t)=>$t->string('sold_note')->nullable(),
    'note'=>fn(Blueprint $t)=>$t->string('note')->nullable(),
   ];
   foreach($cols as $name=>$add) if(!Schema::hasColumn('old_batteries',$name)) Schema::table('old_batteries',$add);
  }
  if(Schema::hasTable('sales') && !Schema::hasColumn('sales','exchange_value'))
   Schema::table('sales',fn(Blueprint $t)=>$t->decimal('exchange_value',14,2)->default(0));
 }
 public function down(): void { Schema::dropIfExists('old_batteries'); }
};
