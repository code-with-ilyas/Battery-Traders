<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  // Self-healing: purani skeleton table ho to sirf missing columns add hon, data safe rahe.
  if(!Schema::hasTable('warranties')) Schema::create('warranties',function(Blueprint $t){
   $t->id();
   $t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->string('customer_name')->nullable();
   $t->string('customer_phone')->nullable();
   $t->string('brand_name')->nullable();
   $t->string('model')->nullable();
   $t->string('invoice_no')->nullable()->index();
   $t->string('serial_no')->nullable()->index();
   $t->date('purchase_date')->nullable();
   $t->unsignedInteger('warranty_months')->default(12);
   $t->date('expiry_date')->nullable()->index();
   $t->string('image')->nullable();
   $t->string('note')->nullable();
   $t->timestamps();
  });
  else {
   $cols=[
    'customer_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('customer_id')->nullable(),
    'product_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('product_id')->nullable(),
    'sale_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('sale_id')->nullable(),
    'user_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('user_id')->nullable(),
    'customer_name'=>fn(Blueprint $t)=>$t->string('customer_name')->nullable(),
    'customer_phone'=>fn(Blueprint $t)=>$t->string('customer_phone')->nullable(),
    'brand_name'=>fn(Blueprint $t)=>$t->string('brand_name')->nullable(),
    'model'=>fn(Blueprint $t)=>$t->string('model')->nullable(),
    'invoice_no'=>fn(Blueprint $t)=>$t->string('invoice_no')->nullable(),
    'serial_no'=>fn(Blueprint $t)=>$t->string('serial_no')->nullable(),
    'purchase_date'=>fn(Blueprint $t)=>$t->date('purchase_date')->nullable(),
    'warranty_months'=>fn(Blueprint $t)=>$t->unsignedInteger('warranty_months')->default(12),
    'expiry_date'=>fn(Blueprint $t)=>$t->date('expiry_date')->nullable(),
    'image'=>fn(Blueprint $t)=>$t->string('image')->nullable(),
    'note'=>fn(Blueprint $t)=>$t->string('note')->nullable(),
   ];
   foreach($cols as $name=>$add) if(!Schema::hasColumn('warranties',$name)) Schema::table('warranties',$add);
  }
  if(!Schema::hasTable('warranty_claims')) Schema::create('warranty_claims',function(Blueprint $t){
   $t->id();
   $t->foreignId('warranty_id')->constrained()->cascadeOnDelete();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->date('claim_date')->nullable();
   $t->text('problem')->nullable();
   $t->string('status')->default('pending');
   $t->string('replacement_detail')->nullable();
   $t->string('resolution_note')->nullable();
   $t->timestamps();
  });
  else {
   $cols=[
    'warranty_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('warranty_id')->nullable(),
    'user_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('user_id')->nullable(),
    'claim_date'=>fn(Blueprint $t)=>$t->date('claim_date')->nullable(),
    'problem'=>fn(Blueprint $t)=>$t->text('problem')->nullable(),
    'status'=>fn(Blueprint $t)=>$t->string('status')->default('pending'),
    'replacement_detail'=>fn(Blueprint $t)=>$t->string('replacement_detail')->nullable(),
    'resolution_note'=>fn(Blueprint $t)=>$t->string('resolution_note')->nullable(),
   ];
   foreach($cols as $name=>$add) if(!Schema::hasColumn('warranty_claims',$name)) Schema::table('warranty_claims',$add);
  }
 }
 public function down(): void { Schema::dropIfExists('warranty_claims'); Schema::dropIfExists('warranties'); }
};
