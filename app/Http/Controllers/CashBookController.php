<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\OldBattery;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
class CashBookController extends Controller
{
 public function index(Request $request): View
 {
  $date=$request->filled('date')?Carbon::parse($request->date):today();
  $saleReceived=(float)Sale::whereDate('sale_date',$date)->sum('paid_amount');
  $customerPayments=(float)CustomerPayment::whereDate('payment_date',$date)->sum('amount');
  $oldBatterySold=(float)OldBattery::whereDate('sold_date',$date)->sum('sold_amount');
  $purchasePaid=(float)Purchase::whereDate('purchase_date',$date)->sum('paid_amount');
  $supplierPayments=(float)SupplierPayment::whereDate('payment_date',$date)->sum('amount');
  $expenses=(float)Expense::whereDate('expense_date',$date)->sum('amount');
  $cashIn=$saleReceived+$customerPayments+$oldBatterySold;
  $cashOut=$purchasePaid+$supplierPayments+$expenses;

  $entries=collect();
  foreach(Sale::with('customer')->whereDate('sale_date',$date)->where('paid_amount','>',0)->get() as $s)
   $entries->push(['type'=>'Sale Received','detail'=>$s->invoice_no.' — '.$s->customerName(),'in'=>(float)$s->paid_amount,'out'=>0]);
  foreach(CustomerPayment::with('customer')->whereDate('payment_date',$date)->get() as $p)
   $entries->push(['type'=>'Customer Payment','detail'=>($p->customer?->name??'Customer').' ('.$p->payment_method.')','in'=>(float)$p->amount,'out'=>0]);
  foreach(OldBattery::whereDate('sold_date',$date)->whereNotNull('sold_amount')->get() as $o)
   $entries->push(['type'=>'Old Battery Sold','detail'=>$o->displayName(),'in'=>(float)$o->sold_amount,'out'=>0]);
  foreach(Purchase::with('supplier')->whereDate('purchase_date',$date)->where('paid_amount','>',0)->get() as $p)
   $entries->push(['type'=>'Purchase Paid','detail'=>($p->invoice_no?:'Purchase').' — '.($p->supplier?->name??''),'in'=>0,'out'=>(float)$p->paid_amount]);
  foreach(SupplierPayment::with('supplier')->whereDate('payment_date',$date)->get() as $p)
   $entries->push(['type'=>'Supplier Payment','detail'=>($p->supplier?->name??'Supplier').' ('.$p->payment_method.')','in'=>0,'out'=>(float)$p->amount]);
  foreach(Expense::whereDate('expense_date',$date)->get() as $e)
   $entries->push(['type'=>'Expense','detail'=>$e->category.($e->title?' — '.$e->title:''),'in'=>0,'out'=>(float)$e->amount]);

  return view('cash-book.index',[
   'date'=>$date,'entries'=>$entries,
   'saleReceived'=>$saleReceived,'customerPayments'=>$customerPayments,'oldBatterySold'=>$oldBatterySold,
   'purchasePaid'=>$purchasePaid,'supplierPayments'=>$supplierPayments,'expenses'=>$expenses,
   'cashIn'=>$cashIn,'cashOut'=>$cashOut,'netCash'=>round($cashIn-$cashOut,2),
   'receivable'=>Customer::all()->sum(fn($c)=>max($c->balance(),0)),
   'payable'=>Supplier::all()->sum(fn($s)=>max($s->balance(),0)),
  ]);
 }
}
