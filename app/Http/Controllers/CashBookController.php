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
  // Design 7 pills: Today / Yesterday / This Week / This Month, ya date select se ek din.
  $period = $request->input('period');
  if ($period === 'yesterday') { $from = today()->subDay(); $to = today()->subDay(); }
  elseif ($period === 'week') { $from = today()->startOfWeek(); $to = today()->endOfWeek(); }
  elseif ($period === 'month') { $from = today()->startOfMonth(); $to = today()->endOfMonth(); }
  elseif ($request->filled('date')) { $from = Carbon::parse($request->date); $to = $from->copy(); $period = $from->isToday() ? 'today' : 'date'; }
  else { $from = today(); $to = today(); $period = 'today'; }
  $date = $from->copy();
  $range = fn($q, $col) => $q->whereDate($col, '>=', $from)->whereDate($col, '<=', $to);

  $saleReceived=(float)$range(Sale::query(),'sale_date')->sum('paid_amount');
  $customerPayments=(float)$range(CustomerPayment::query(),'payment_date')->sum('amount');
  $oldBatterySold=(float)$range(OldBattery::query(),'sold_date')->sum('sold_amount');
  $purchasePaid=(float)$range(Purchase::query(),'purchase_date')->sum('paid_amount');
  $supplierPayments=(float)$range(SupplierPayment::query(),'payment_date')->sum('amount');
  $expenses=(float)$range(Expense::query(),'expense_date')->sum('amount');
  $cashIn=$saleReceived+$customerPayments+$oldBatterySold;
  $cashOut=$purchasePaid+$supplierPayments+$expenses;

  $entries=collect();
  foreach($range(Sale::with('customer'),'sale_date')->where('paid_amount','>',0)->get() as $s)
   $entries->push(['date'=>$s->sale_date,'type'=>'Sale Received','detail'=>$s->invoice_no.' — '.$s->customerName(),'in'=>(float)$s->paid_amount,'out'=>0]);
  foreach($range(CustomerPayment::with('customer'),'payment_date')->get() as $p)
   $entries->push(['date'=>$p->payment_date,'type'=>'Customer Payment','detail'=>($p->customer?->name??'Customer').' ('.$p->payment_method.')','in'=>(float)$p->amount,'out'=>0]);
  foreach($range(OldBattery::query(),'sold_date')->whereNotNull('sold_amount')->get() as $o)
   $entries->push(['date'=>$o->sold_date,'type'=>'Old Battery Sold','detail'=>$o->displayName(),'in'=>(float)$o->sold_amount,'out'=>0]);
  foreach($range(Purchase::with('supplier'),'purchase_date')->where('paid_amount','>',0)->get() as $p)
   $entries->push(['date'=>$p->purchase_date,'type'=>'Purchase Paid','detail'=>($p->invoice_no?:'Purchase').' — '.($p->supplier?->name??''),'in'=>0,'out'=>(float)$p->paid_amount]);
  foreach($range(SupplierPayment::with('supplier'),'payment_date')->get() as $p)
   $entries->push(['date'=>$p->payment_date,'type'=>'Supplier Payment','detail'=>($p->supplier?->name??'Supplier').' ('.$p->payment_method.')','in'=>0,'out'=>(float)$p->amount]);
  foreach($range(Expense::query(),'expense_date')->get() as $e)
   $entries->push(['date'=>$e->expense_date,'type'=>'Expense','detail'=>$e->category.($e->title?' — '.$e->title:''),'in'=>0,'out'=>(float)$e->amount]);
  $entries=$entries->sortBy(fn($e)=>$e['date']?->timestamp ?? 0)->values();
  // Pagination 100 per page: running balance pehle poori list par hisaab
  // hota hai taake page 2 par balance sahi continue ho, phir 100 ka page.
  $running=0;
  $entries=$entries->map(function($e)use(&$running){$running+=$e['in']-$e['out'];$e['running']=$running;return $e;});
  $page=max(1,(int)$request->page);
  $entries=new \Illuminate\Pagination\LengthAwarePaginator($entries->forPage($page,100),$entries->count(),100,$page,['path'=>$request->url(),'query'=>$request->query()]);

  return view('cash-book.index',[
   'date'=>$date,'from'=>$from,'to'=>$to,'period'=>$period,'entries'=>$entries,
   'saleReceived'=>$saleReceived,'customerPayments'=>$customerPayments,'oldBatterySold'=>$oldBatterySold,
   'purchasePaid'=>$purchasePaid,'supplierPayments'=>$supplierPayments,'expenses'=>$expenses,
   'cashIn'=>$cashIn,'cashOut'=>$cashOut,'netCash'=>round($cashIn-$cashOut,2),
   'receivable'=>Customer::all()->sum(fn($c)=>max($c->balance(),0)),
   'payable'=>Supplier::all()->sum(fn($s)=>max($s->balance(),0)),
  ]);
 }
}
