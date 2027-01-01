<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\Warranty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
class ReportController extends Controller
{
 public const TYPES=[
  'sales'=>'Sales Report','purchases'=>'Purchases Report','expenses'=>'Expenses Report',
  'profit'=>'Profit Report','stock'=>'Stock / Low Stock Report',
  'customers'=>'Customer Outstanding Report','suppliers'=>'Supplier Payable Report',
  'exchange'=>'Old Battery Exchange Report','warranty'=>'Warranty Report',
 ];
 public function index(Request $request): View
 {
  $type=array_key_exists((string)$request->type,self::TYPES)?(string)$request->type:'sales';
  $from=$request->filled('from')?Carbon::parse($request->from):today()->startOfMonth();
  $to=$request->filled('to')?Carbon::parse($request->to):today();
  if($to->lt($from)) [$from,$to]=[$to,$from];
  $search=trim((string)$request->search);
  $items=null; $totals=[]; $profit=null;

  switch($type){
   case 'sales':
    $q=Sale::with('customer')->whereBetween('sale_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhereHas('customer',fn($c)=>$c->where('name','like',"%$search%")->orWhere('phone','like',"%$search%"))));
    $totals=['Total Sales'=>(float)(clone $q)->sum('total'),'Received'=>(float)(clone $q)->sum('paid_amount'),'Remaining'=>(float)(clone $q)->sum('total')-(float)(clone $q)->sum('paid_amount'),'Exchange Value'=>(float)(clone $q)->sum('exchange_value')];
    $items=$q->latest('sale_date')->latest('id')->paginate(100)->withQueryString(); break;
   case 'purchases':
    $q=Purchase::with('supplier')->whereBetween('purchase_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhereHas('supplier',fn($s)=>$s->where('name','like',"%$search%"))));
    $totals=['Total Purchases'=>(float)(clone $q)->sum('total'),'Paid'=>(float)(clone $q)->sum('paid_amount'),'Payable'=>(float)(clone $q)->sum('total')-(float)(clone $q)->sum('paid_amount')];
    $items=$q->latest('purchase_date')->latest('id')->paginate(100)->withQueryString(); break;
   case 'expenses':
    $q=Expense::whereBetween('expense_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('title','like',"%$search%")->orWhere('category','like',"%$search%")));
    $totals=['Total Expenses'=>(float)(clone $q)->sum('amount')];
    $items=$q->latest('expense_date')->latest('id')->paginate(100)->withQueryString(); break;
   case 'stock':
    $q=Product::with(['brand','category'])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('name','like',"%$search%")->orWhere('sku','like',"%$search%")->orWhereHas('brand',fn($b)=>$b->where('name','like',"%$search%"))))
     ->when($request->filter==='low',fn($w)=>$w->whereColumn('current_stock','<=','min_stock'));
    $totals=['Total Stock'=>(int)Product::sum('current_stock'),'Stock Value'=>(float)Product::selectRaw('SUM(current_stock*purchase_price) as v')->value('v'),'Low Stock Products'=>Product::whereColumn('current_stock','<=','min_stock')->count()];
    $items=$q->orderBy('current_stock')->paginate(100)->withQueryString(); break;
   case 'customers':
    $all=Customer::when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('name','like',"%$search%")->orWhere('phone','like',"%$search%")))->orderBy('name')->get()
     ->map(fn($c)=>['model'=>$c,'balance'=>$c->balance()])->filter(fn($r)=>$r['balance']>0)->values();
    $totals=['Total Receivable'=>(float)$all->sum('balance'),'Customers'=>$all->count()];
    $items=$this->paginateCollection($all,$request); break;
   case 'suppliers':
    $all=Supplier::when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('name','like',"%$search%")->orWhere('phone','like',"%$search%")))->orderBy('name')->get()
     ->map(fn($s)=>['model'=>$s,'balance'=>$s->balance()])->filter(fn($r)=>$r['balance']>0)->values();
    $totals=['Total Payable'=>(float)$all->sum('balance'),'Suppliers'=>$all->count()];
    $items=$this->paginateCollection($all,$request); break;
   case 'exchange':
    $q=OldBattery::with(['customer','sale'])->whereBetween('received_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('brand_name','like',"%$search%")->orWhere('model','like',"%$search%")));
    $sold=OldBattery::whereBetween('sold_date',[$from,$to]);
    $totals=['Old Battery Stock'=>(int)OldBattery::where('status','in_stock')->sum('quantity'),'Stock Value'=>(float)OldBattery::where('status','in_stock')->sum('exchange_value'),'Sold Amount'=>(float)(clone $sold)->sum('sold_amount'),'Sold Profit/Loss'=>(float)(clone $sold)->sum('sold_amount')-(float)(clone $sold)->sum('exchange_value')];
    $items=$q->latest('received_date')->latest('id')->paginate(100)->withQueryString(); break;
   case 'warranty':
    $q=Warranty::with(['customer','product.brand'])->whereBetween('purchase_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhere('serial_no','like',"%$search%")->orWhere('customer_name','like',"%$search%")->orWhere('customer_phone','like',"%$search%")));
    $totals=['Active Warranty'=>Warranty::whereDate('expiry_date','>=',today())->count(),'Expiring Soon'=>Warranty::whereBetween('expiry_date',[today(),today()->addDays(30)])->count(),'Expired'=>Warranty::whereDate('expiry_date','<',today())->count()];
    $items=$q->latest('purchase_date')->latest('id')->paginate(100)->withQueryString(); break;
   case 'profit':
    $salesTotal=(float)Sale::whereBetween('sale_date',[$from,$to])->sum('total');
    $cost=(float)SaleItem::whereHas('sale',fn($s)=>$s->whereBetween('sale_date',[$from,$to]))->selectRaw('SUM(quantity*cost_price) as v')->value('v');
    $expenses=(float)Expense::whereBetween('expense_date',[$from,$to])->sum('amount');
    $purchases=(float)Purchase::whereBetween('purchase_date',[$from,$to])->sum('total');
    $sold=OldBattery::whereBetween('sold_date',[$from,$to]);
    $oldProfit=(float)(clone $sold)->sum('sold_amount')-(float)(clone $sold)->sum('exchange_value');
    $gross=round($salesTotal-$cost,2);
    $profit=['sales'=>$salesTotal,'cost'=>$cost,'gross'=>$gross,'expenses'=>$expenses,'purchases'=>$purchases,'oldProfit'=>round($oldProfit,2),'net'=>round($gross+$oldProfit-$expenses,2)];
    $totals=['Net Profit'=>$profit['net']];
    break;
  }
  return view('reports.index',[
   'types'=>self::TYPES,'type'=>$type,'from'=>$from,'to'=>$to,'search'=>$search,
   'items'=>$items,'totals'=>$totals,'profit'=>$profit,
   'company'=>Setting::get('company_name','Sanan Battery Traders'),
  ]);
 }

 // Download: pehle Reports mein download tha hi nahi (sirf Print A4 tha),
 // is liye download nahi hota tha. Ab har report type CSV (Excel) mein
 // download hogi, wahi date/search/filter jo page par laga hai.
 public function download(Request $request): StreamedResponse
 {
  $type=array_key_exists((string)$request->type,self::TYPES)?(string)$request->type:'sales';
  $from=$request->filled('from')?Carbon::parse($request->from):today()->startOfMonth();
  $to=$request->filled('to')?Carbon::parse($request->to):today();
  if($to->lt($from)) [$from,$to]=[$to,$from];
  $search=trim((string)$request->search);
  $rows=[]; $head=[];
  switch($type){
   case 'sales':
    $head=['S.No','Date','Invoice','Customer','Total','Received','Remaining'];
    Sale::with('customer')->whereBetween('sale_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhereHas('customer',fn($c)=>$c->where('name','like',"%$search%")->orWhere('phone','like',"%$search%"))))
     ->latest('sale_date')->latest('id')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,$s->sale_date->format('d-m-Y'),$s->invoice_no,$s->customerName(),$s->total,$s->paid_amount,$s->remaining()];});
    break;
   case 'purchases':
    $head=['S.No','Date','Invoice','Supplier','Total','Paid','Payable'];
    Purchase::with('supplier')->whereBetween('purchase_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhereHas('supplier',fn($s)=>$s->where('name','like',"%$search%"))))
     ->latest('purchase_date')->latest('id')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,$s->purchase_date->format('d-m-Y'),$s->invoice_no,$s->supplier?->name,$s->total,$s->paid_amount,$s->remaining()];});
    break;
   case 'expenses':
    $head=['S.No','Date','Category','Title','Method','Amount'];
    Expense::whereBetween('expense_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('title','like',"%$search%")->orWhere('category','like',"%$search%")))
     ->latest('expense_date')->latest('id')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,$s->expense_date?->format('d-m-Y'),$s->category,$s->title,$s->payment_method,$s->amount];});
    break;
   case 'stock':
    $head=['S.No','Product','SKU','Stock','Min Stock','Stock Value'];
    Product::with(['brand','category'])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('name','like',"%$search%")->orWhere('sku','like',"%$search%")->orWhereHas('brand',fn($b)=>$b->where('name','like',"%$search%"))))
     ->when($request->filter==='low',fn($w)=>$w->whereColumn('current_stock','<=','min_stock'))
     ->orderBy('current_stock')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,trim(($s->brand?->name??'').' '.$s->name.' '.$s->model),$s->sku,$s->current_stock,$s->min_stock,$s->current_stock*$s->purchase_price];});
    break;
   case 'customers':
   case 'suppliers':
    $head=['S.No','Name','WhatsApp',$type==='customers'?'Receivable':'Payable'];
    $model=$type==='customers'?Customer::class:Supplier::class;
    $model::when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('name','like',"%$search%")->orWhere('phone','like',"%$search%")))
     ->orderBy('name')->get()
     ->map(fn($c)=>['model'=>$c,'balance'=>$c->balance()])->filter(fn($r)=>$r['balance']>0)->values()
     ->each(function($r,$i)use(&$rows){$rows[]=[$i+1,$r['model']->name,$r['model']->phone,$r['balance']];});
    break;
   case 'exchange':
    $head=['S.No','Date','Old Battery','Customer','Exchange Value','Status','Sold Amount','Profit/Loss'];
    OldBattery::with(['customer','sale'])->whereBetween('received_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('brand_name','like',"%$search%")->orWhere('model','like',"%$search%")))
     ->latest('received_date')->latest('id')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,$s->received_date?->format('d-m-Y'),$s->displayName(),$s->customer?->name??'Walk-in',$s->exchange_value,$s->isSold()?'Sold':'In Stock',$s->isSold()?$s->sold_amount:'',$s->isSold()?$s->profit():''];});
    break;
   case 'warranty':
    $head=['S.No','Customer','Battery','Invoice','Serial','Expiry','Status'];
    Warranty::with(['customer','product.brand'])->whereBetween('purchase_date',[$from,$to])
     ->when($search!=='',fn($w)=>$w->where(fn($x)=>$x->where('invoice_no','like',"%$search%")->orWhere('serial_no','like',"%$search%")->orWhere('customer_name','like',"%$search%")->orWhere('customer_phone','like',"%$search%")))
     ->latest('purchase_date')->latest('id')->get()
     ->each(function($s,$i)use(&$rows){$rows[]=[$i+1,$s->displayCustomer(),$s->displayProduct(),$s->invoice_no,$s->serial_no,$s->expiry_date?->format('d-m-Y'),$s->statusLabel()];});
    break;
   case 'profit':
    $head=['Item','Amount'];
    $salesTotal=(float)Sale::whereBetween('sale_date',[$from,$to])->sum('total');
    $cost=(float)SaleItem::whereHas('sale',fn($s)=>$s->whereBetween('sale_date',[$from,$to]))->selectRaw('SUM(quantity*cost_price) as v')->value('v');
    $expenses=(float)Expense::whereBetween('expense_date',[$from,$to])->sum('amount');
    $purchases=(float)Purchase::whereBetween('purchase_date',[$from,$to])->sum('total');
    $sold=OldBattery::whereBetween('sold_date',[$from,$to]);
    $oldProfit=(float)(clone $sold)->sum('sold_amount')-(float)(clone $sold)->sum('exchange_value');
    $gross=round($salesTotal-$cost,2);
    $rows=[['Total Sales',$salesTotal],['Sold Batteries ki Cost',$cost],['Gross Profit',$gross],['Old Battery Sold Profit/Loss',round($oldProfit,2)],['Expenses',$expenses],['Net Profit',round($gross+$oldProfit-$expenses,2)],['Purchases (maloomat ke liye)',$purchases]];
    break;
  }
  $file=$type.'-report-'.$from->toDateString().'-to-'.$to->toDateString().'.csv';
  return response()->streamDownload(function()use($head,$rows){
   $out=fopen('php://output','w');
   fwrite($out,"\xEF\xBB\xBF"); // Excel mein naam sahi khulen
   fputcsv($out,$head);
   foreach($rows as $row) fputcsv($out,$row);
   fclose($out);
  },$file,['Content-Type'=>'text/csv; charset=UTF-8']);
 }
 private function paginateCollection($all,Request $request)
 {
  $page=max(1,(int)$request->page);
  return new \Illuminate\Pagination\LengthAwarePaginator($all->forPage($page,100),$all->count(),100,$page,['path'=>$request->url(),'query'=>$request->query()]);
 }
}
