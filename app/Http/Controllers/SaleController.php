<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\OldBattery;
use App\Support\PublicUpload;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $items=Sale::with('customer')->withCount('items')->withSum('items','quantity')
            ->when($request->filled('search'),fn($q)=>$q->where(fn($w)=>$w->where('invoice_no','like','%'.$request->search.'%')->orWhereHas('customer',fn($s)=>$s->where('name','like','%'.$request->search.'%')->orWhere('phone','like','%'.$request->search.'%'))))
            ->latest('sale_date')->latest('id')->paginate(100)->withQueryString();
        return view('sales.index',['items'=>$items,'todayTotal'=>(float)Sale::whereDate('sale_date',today())->sum('total')]);
    }
    public function create(): View
    {
        return view('sales.form',['customers'=>Customer::where('is_active',true)->orderBy('name')->get(),'products'=>Product::with('brand')->where('is_active',true)->orderBy('name')->get()]);
    }
    public function store(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data=$request->validate([
            'customer_id'=>['nullable','exists:customers,id'],'sale_date'=>['required','date'],
            'price_type'=>['required',Rule::in(['retail','wholesale'])],
            'discount'=>['nullable','numeric','min:0'],'paid_amount'=>['nullable','numeric','min:0'],
            'payment_method'=>['required',Rule::in(['Cash','Bank','JazzCash','Easypaisa','Other'])],
            'note'=>['nullable','string','max:255'],
            'action'=>['nullable',Rule::in(['save','save_print'])],
            'has_exchange'=>['boolean'],
            'exchange_brand'=>['nullable','string','max:100'],'exchange_model'=>['nullable','string','max:100'],
            'exchange_condition'=>['nullable',Rule::in(['Good','Used','Weak','Dead','Damaged'])],
            'exchange_plates'=>['nullable','string','max:50'],'exchange_weight'=>['nullable','numeric','min:0'],
            'exchange_quantity'=>['nullable','integer','min:1'],'exchange_value'=>['nullable','numeric','min:0'],
            'exchange_image'=>['nullable','image','max:5120'],
            'items'=>['required','array','min:1'],
            'items.*.product_id'=>['required','exists:products,id'],'items.*.quantity'=>['required','integer','min:1'],'items.*.unit_price'=>['required','numeric','min:0'],
        ]);
        $rows=collect($data['items'])->groupBy(fn($i)=>$i['product_id'].'|'.$i['unit_price'])
            ->map(fn($g)=>['product_id'=>(int)$g->first()['product_id'],'quantity'=>$g->sum('quantity'),'unit_price'=>(float)$g->first()['unit_price']])->values();
        // Stock pehle check kar lo taake aadhi sale na bane
        foreach($rows->groupBy('product_id') as $pid=>$g){
            $p=Product::findOrFail($pid);
            if($p->current_stock<=0) throw ValidationException::withMessages(['items'=>$p->name.' ki quantity zero hai, barah-e-meharbani ye add nahi kar sakte.']);
            if($g->sum('quantity')>$p->current_stock) throw ValidationException::withMessages(['items'=>$p->name.' ka stock sirf '.$p->current_stock.' hai, is se zyada add nahi kar sakte.']);
        }
        $subtotal=$rows->sum(fn($r)=>$r['quantity']*$r['unit_price']);
        $discount=(float)($data['discount']??0); $paid=(float)($data['paid_amount']??0);
        $exchange=$request->boolean('has_exchange')?(float)($data['exchange_value']??0):0;
        if($request->boolean('has_exchange') && $exchange<=0) throw ValidationException::withMessages(['exchange_value'=>'Old battery exchange value likhen.']);
        if($exchange>$subtotal-$discount+0.001) throw ValidationException::withMessages(['exchange_value'=>'Exchange value total se zyada hai. Total: Rs '.number_format($subtotal-$discount,2)]);
        $total=round($subtotal-$discount-$exchange,2);
        if($total<0) throw ValidationException::withMessages(['discount'=>'Discount total se zyada hai.']);
        if($paid>$total+0.001) throw ValidationException::withMessages(['paid_amount'=>'Paid amount total se zyada hai. Total: Rs '.number_format($total,2)]);
        if(empty($data['customer_id']) && $paid<$total-0.001) throw ValidationException::withMessages(['customer_id'=>'Udhar (remaining) ke liye customer select karen. Walk-in par full payment len.']);

        $sale=DB::transaction(function() use($data,$rows,$subtotal,$discount,$exchange,$total,$paid,$request,$inventory){
            $sale=Sale::create(['customer_id'=>$data['customer_id']??null,'user_id'=>$request->user()->id,'sale_date'=>$data['sale_date'],'price_type'=>$data['price_type'],'subtotal'=>$subtotal,'discount'=>$discount,'exchange_value'=>$exchange,'total'=>$total,'paid_amount'=>$paid,'payment_method'=>$data['payment_method'],'note'=>$data['note']??null]);
            $prefix=Setting::get('invoice_prefix','INV-')?:'INV-';
            $sale->update(['invoice_no'=>$prefix.str_pad((string)$sale->id,4,'0',STR_PAD_LEFT)]);
            foreach($rows as $row){
                $product=Product::findOrFail($row['product_id']);
                $sale->items()->create($row+['cost_price'=>$product->purchase_price,'total'=>round($row['quantity']*$row['unit_price'],2)]);
                $inventory->move($product,'remove',(int)$row['quantity'],'Sale '.$sale->invoice_no,$request->user(),'SALE-'.$sale->id);
            }
            if($exchange>0){
                OldBattery::create([
                    'sale_id'=>$sale->id,'customer_id'=>$data['customer_id']??null,'user_id'=>$request->user()->id,
                    'received_date'=>$data['sale_date'],'brand_name'=>$data['exchange_brand']??null,'model'=>$data['exchange_model']??null,
                    'condition'=>$data['exchange_condition']??'Used','plates'=>$data['exchange_plates']??null,
                    'weight'=>$data['exchange_weight']??null,'quantity'=>(int)($data['exchange_quantity']??1),
                    'exchange_value'=>$exchange,'status'=>'in_stock',
                    'image'=>$request->hasFile('exchange_image')?PublicUpload::store($request->file('exchange_image'),'old-batteries'):null,
                ]);
            }
            return $sale;
        });
        $message=$exchange>0?'Sale save ho gayi — old battery exchange stock mein add ho gayi hai.':'Sale save ho gayi, stock kam ho gaya hai.';
        if(($data['action']??'save')==='save_print') return redirect()->route('sales.show',[$sale,'auto_print'=>1])->with('success',$message);
        return redirect()->route('sales.create')->with('success',$message);
    }
    public function show(Sale $sale): View { $sale->load(['customer','items.product.brand','user','oldBattery']); return view('sales.show',['item'=>$sale]); }
    public function destroy(Request $request, Sale $sale, InventoryService $inventory): RedirectResponse
    {
        if($sale->oldBattery && $sale->oldBattery->isSold())
            throw ValidationException::withMessages(['sale'=>'Is sale ki old battery aage sold ho chuki hai, sale delete nahi ho sakti.']);
        DB::transaction(function() use($request,$sale,$inventory){
            if($sale->oldBattery){ PublicUpload::delete($sale->oldBattery->image); $sale->oldBattery->delete(); }
            foreach($sale->items as $item){
                $inventory->move($item->product,'add',(int)$item->quantity,'Sale delete '.$sale->invoice_no,$request->user(),'SALE-DEL-'.$sale->id);
            }
            $sale->delete();
        });
        return redirect()->route('sales.index')->with('success','Sale delete ho gayi, stock wapas aa gaya hai.');
    }
}
