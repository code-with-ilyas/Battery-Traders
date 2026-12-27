<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  // Self-healing: purani skeleton table ho to sirf missing columns add hon, data safe rahe.
  if(!Schema::hasTable('expenses')) Schema::create('expenses',function(Blueprint $t){
   $t->id();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->string('category')->default('Other')->index();
   $t->string('title')->nullable();
   $t->date('expense_date')->nullable()->index();
   $t->decimal('amount',14,2)->default(0);
   $t->string('payment_method')->default('Cash');
   $t->string('description')->nullable();
   $t->string('image')->nullable();
   $t->timestamps();
  });
  else {
   $cols=[
    'user_id'=>fn(Blueprint $t)=>$t->unsignedBigInteger('user_id')->nullable(),
    'category'=>fn(Blueprint $t)=>$t->string('category')->default('Other'),
    'title'=>fn(Blueprint $t)=>$t->string('title')->nullable(),
    'expense_date'=>fn(Blueprint $t)=>$t->date('expense_date')->nullable(),
    'amount'=>fn(Blueprint $t)=>$t->decimal('amount',14,2)->default(0),
    'payment_method'=>fn(Blueprint $t)=>$t->string('payment_method')->default('Cash'),
    'description'=>fn(Blueprint $t)=>$t->string('description')->nullable(),
    'image'=>fn(Blueprint $t)=>$t->string('image')->nullable(),
   ];
   foreach($cols as $name=>$add) if(!Schema::hasColumn('expenses',$name)) Schema::table('expenses',$add);
  }
 }
 public function down(): void {
  // Data safe: rollback par table drop nahi hoti.
 }
};
