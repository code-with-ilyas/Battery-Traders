<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $items=Purchase::with('supplier')->withCount('items')->withSum('items','quantity')
            ->when($request->filled('search'),fn($q)=>$q->where(fn($w)=>$w->where('invoice_no','like','%'.$request->search.'%')->orWhereHas('supplier',fn($s)=>$s->where('name','like','%'.$request->search.'%'))))
            ->latest('purchase_date')->latest('id')->paginate(100)->withQueryString();
        return view('purchases.index',compact('items'));
    }
    public function create(): View
    {
        return view('purchases.form',['suppliers'=>Supplier::where('is_active',true)->orderBy('name')->get(),'products'=>Product::with('brand')->where('is_active',true)->orderBy('name')->get()]);
    }
    public function store(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data=$request->validate([
            'supplier_id'=>['required','exists:suppliers,id'],'invoice_no'=>['nullable','string','max:100'],
            'purchase_date'=>['required','date'],'discount'=>['nullable','numeric','min:0'],'other_charges'=>['nullable','numeric','min:0'],
            'paid_amount'=>['nullable','numeric','min:0'],'payment_method'=>['required',Rule::in(['Cash','Bank','JazzCash','Easypaisa','Other'])],
            'note'=>['nullable','string','max:255'],'items'=>['required','array','min:1'],
            'items.*.product_id'=>['required','exists:products,id'],'items.*.quantity'=>['required','integer','min:1'],'items.*.unit_price'=>['required','numeric','min:0'],
        ]);
        // Same product do rows mein ho to ek kar do
        $rows=collect($data['items'])->groupBy('product_id')->map(fn($g)=>['product_id'=>(int)$g->first()['product_id'],'quantity'=>$g->sum('quantity'),'unit_price'=>(float)$g->last()['unit_price']])->values();
        $subtotal=$rows->sum(fn($r)=>$r['quantity']*$r['unit_price']);
        $discount=(float)($data['discount']??0); $charges=(float)($data['other_charges']??0); $paid=(float)($data['paid_amount']??0);
        $total=round($subtotal-$discount+$charges,2);
        if($total<0) throw ValidationException::withMessages(['discount'=>'Discount total se zyada hai.']);
        if($paid>$total+0.001) throw ValidationException::withMessages(['paid_amount'=>'Paid amount total se zyada hai. Total: Rs '.number_format($total,2)]);

        $purchase=DB::transaction(function() use($data,$rows,$subtotal,$discount,$charges,$total,$paid,$request,$inventory){
            $purchase=Purchase::create(['supplier_id'=>$data['supplier_id'],'user_id'=>$request->user()->id,'invoice_no'=>$data['invoice_no']??null,'purchase_date'=>$data['purchase_date'],'subtotal'=>$subtotal,'discount'=>$discount,'other_charges'=>$charges,'total'=>$total,'paid_amount'=>$paid,'payment_method'=>$data['payment_method'],'note'=>$data['note']??null]);
            foreach($rows as $row){
                $purchase->items()->create($row+['total'=>round($row['quantity']*$row['unit_price'],2)]);
                $product=Product::findOrFail($row['product_id']);
                $inventory->move($product,'add',(int)$row['quantity'],'Purchase '.($purchase->invoice_no?:'#'.$purchase->id),$request->user(),'PUR-'.$purchase->id);
                $product->update(['purchase_price'=>$row['unit_price']]);
            }
            return $purchase;
        });
        return redirect()->route('purchases.show',$purchase)->with('success','Purchase save ho gayi, stock add ho gaya hai.');
    }
    public function show(Purchase $purchase): View { $purchase->load(['supplier','items.product.brand','user']); return view('purchases.show',['item'=>$purchase]); }
    public function destroy(Request $request, Purchase $purchase, InventoryService $inventory): RedirectResponse
    {
        DB::transaction(function() use($request,$purchase,$inventory){
            foreach($purchase->items as $item){
                $inventory->move($item->product,'remove',(int)$item->quantity,'Purchase delete '.($purchase->invoice_no?:'#'.$purchase->id),$request->user(),'PUR-DEL-'.$purchase->id);
            }
            $purchase->delete();
        });
        return redirect()->route('purchases.index')->with('success','Purchase delete ho gayi, stock kam ho gaya hai.');
    }
}
