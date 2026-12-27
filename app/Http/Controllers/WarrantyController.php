<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use App\Support\PublicUpload;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarrantyController extends Controller
{
    public function index(Request $request): View
    {
        $items=Warranty::with(['customer','product.brand','sale'])->withCount('claims')
            ->when($request->filled('status'),function($q) use ($request){
                match($request->status){
                    'expired'=>$q->whereDate('expiry_date','<',today()),
                    'expiring_soon'=>$q->whereBetween('expiry_date',[today(),today()->addDays(30)]),
                    'active'=>$q->whereDate('expiry_date','>',today()->addDays(30)),
                    default=>null,
                };
            })
            ->when($request->filled('search'),fn($q)=>$q->where(fn($w)=>$w
                ->where('invoice_no','like','%'.$request->search.'%')
                ->orWhere('serial_no','like','%'.$request->search.'%')
                ->orWhere('customer_name','like','%'.$request->search.'%')
                ->orWhere('customer_phone','like','%'.$request->search.'%')
                ->orWhere('brand_name','like','%'.$request->search.'%')
                ->orWhere('model','like','%'.$request->search.'%')
                ->orWhereHas('customer',fn($s)=>$s->where('name','like','%'.$request->search.'%')->orWhere('phone','like','%'.$request->search.'%')->orWhere('whatsapp','like','%'.$request->search.'%'))
                ->orWhereHas('product',fn($s)=>$s->where('name','like','%'.$request->search.'%')->orWhere('model','like','%'.$request->search.'%')->orWhere('sku','like','%'.$request->search.'%'))))
            ->latest('purchase_date')->latest('id')->paginate(100)->withQueryString();
        return view('warranties.index',[
            'items'=>$items,
            'activeCount'=>Warranty::whereDate('expiry_date','>=',today())->count(),
            'expiringSoonCount'=>Warranty::whereBetween('expiry_date',[today(),today()->addDays(30)])->count(),
            'expiredCount'=>Warranty::whereDate('expiry_date','<',today())->count(),
            'pendingClaims'=>WarrantyClaim::where('status','pending')->count(),
            'status'=>$request->status,
        ]);
    }
    public function create(Request $request): View
    {
        $item=new Warranty(['purchase_date'=>now(),'warranty_months'=>(int)Setting::get('default_warranty_months',12)]);
        if($request->filled('sale_id') && $sale=Sale::with(['customer','items.product.brand'])->find($request->sale_id)){
            $item->sale_id=$sale->id; $item->customer_id=$sale->customer_id;
            $item->customer_name=$sale->customer?->name; $item->customer_phone=$sale->customer?->phone;
            $item->invoice_no=$sale->invoice_no; $item->purchase_date=$sale->sale_date;
            $first=$sale->items->first();
            if($first?->product){ $item->product_id=$first->product_id; $item->brand_name=$first->product->brand?->name; $item->model=$first->product->model; if($first->product->warranty_months) $item->warranty_months=$first->product->warranty_months; }
        }
        if($request->filled('product_id') && $p=Product::with('brand')->find($request->product_id)){
            $item->product_id=$p->id; $item->brand_name=$p->brand?->name; $item->model=$p->model;
            if($p->warranty_months) $item->warranty_months=$p->warranty_months;
        }
        return view('warranties.form',$this->formData($item));
    }
    public function store(Request $request): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')) $data['image']=PublicUpload::store($request->file('image'),'warranties');
        $w=Warranty::create($data+['user_id'=>$request->user()->id]);
        return redirect()->route('warranties.show',$w)->with('success','Warranty register ho gayi hai. Expiry: '.$w->expiry_date->format('d-m-Y'));
    }
    public function show(Warranty $warranty): View
    {
        return view('warranties.show',[
            'item'=>$warranty->load(['customer','product.brand','sale','claims.user']),
            'company'=>Setting::get('company_name','Sanan Battery Traders'),
            'address'=>Setting::get('company_address',''),
            'phone'=>Setting::get('company_phone',''),
            'logo'=>Setting::logoUrl(),
        ]);
    }
    public function edit(Warranty $warranty): View { return view('warranties.form',$this->formData($warranty)); }
    public function update(Request $request, Warranty $warranty): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')){PublicUpload::delete($warranty->image);$data['image']=PublicUpload::store($request->file('image'),'warranties');}
        elseif($request->boolean('remove_image')){PublicUpload::delete($warranty->image);$data['image']=null;}
        $warranty->update($data);
        return redirect()->route('warranties.show',$warranty)->with('success','Warranty update ho gayi hai.');
    }
    public function destroy(Warranty $warranty): RedirectResponse
    {
        PublicUpload::delete($warranty->image);
        $warranty->delete();
        return redirect()->route('warranties.index')->with('success','Warranty delete ho gayi hai.');
    }
    public function storeClaim(Request $request, Warranty $warranty): RedirectResponse
    {
        $data=$request->validate([
            'claim_date'=>['required','date'],
            'problem'=>['required','string','max:1000'],
        ]);
        $warranty->claims()->create($data+['user_id'=>$request->user()->id,'status'=>'pending']);
        return redirect()->route('warranties.show',$warranty)->with('success','Warranty claim add ho gaya hai — status Pending hai.');
    }
    public function updateClaim(Request $request, Warranty $warranty, WarrantyClaim $claim): RedirectResponse
    {
        abort_unless($claim->warranty_id===$warranty->id,404);
        $data=$request->validate([
            'status'=>['required',Rule::in(array_keys(WarrantyClaim::STATUSES))],
            'replacement_detail'=>['nullable','string','max:255'],
            'resolution_note'=>['nullable','string','max:255'],
        ]);
        if($data['status']==='replaced' && empty($data['replacement_detail'])){
            return back()->withErrors(['replacement_detail'=>'Replaced claim mein replacement battery ki detail likhen.'])->withInput();
        }
        $claim->update($data);
        return redirect()->route('warranties.show',$warranty)->with('success','Claim status update ho gaya: '.$claim->fresh()->statusLabel());
    }
    public function destroyClaim(Warranty $warranty, WarrantyClaim $claim): RedirectResponse
    {
        abort_unless($claim->warranty_id===$warranty->id,404);
        $claim->delete();
        return redirect()->route('warranties.show',$warranty)->with('success','Claim delete ho gaya hai.');
    }
    private function formData(Warranty $item): array
    {
        return ['item'=>$item,'customers'=>Customer::orderBy('name')->get(),'products'=>Product::with('brand')->orderBy('name')->get(),
            'sales'=>Sale::with('customer')->latest('sale_date')->latest('id')->limit(100)->get()];
    }
    private function validated(Request $request): array
    {
        $data=$request->validate([
            'customer_id'=>['nullable','exists:customers,id'],
            'product_id'=>['nullable','exists:products,id'],
            'sale_id'=>['nullable','exists:sales,id'],
            'customer_name'=>['nullable','string','max:150'],
            'customer_phone'=>['nullable','string','max:30'],
            'brand_name'=>['nullable','string','max:100'],
            'model'=>['nullable','string','max:100'],
            'invoice_no'=>['nullable','string','max:100'],
            'serial_no'=>['nullable','string','max:100'],
            'purchase_date'=>['required','date'],
            'warranty_months'=>['required','integer','min:0','max:120'],
            'image'=>['nullable','image','max:5120'],
            'remove_image'=>['boolean'],
            'note'=>['nullable','string','max:255'],
        ]);
        unset($data['image'],$data['remove_image']);
        // Product / sale / customer select ho to khaali fields wahan se bhar jayen.
        if(!empty($data['product_id']) && $p=Product::with('brand')->find($data['product_id'])){
            $data['brand_name']=($data['brand_name'] ?? null) ?: $p->brand?->name;
            $data['model']=($data['model'] ?? null) ?: $p->model;
        }
        if(!empty($data['sale_id']) && $s=Sale::with('customer')->find($data['sale_id'])){
            $data['invoice_no']=($data['invoice_no'] ?? null) ?: $s->invoice_no;
            $data['customer_id']=($data['customer_id'] ?? null) ?: $s->customer_id;
        }
        if(!empty($data['customer_id']) && $c=Customer::find($data['customer_id'])){
            $data['customer_name']=($data['customer_name'] ?? null) ?: $c->name;
            $data['customer_phone']=($data['customer_phone'] ?? null) ?: $c->phone;
        }
        $data['expiry_date']=Carbon::parse($data['purchase_date'])->addMonthsNoOverflow((int)$data['warranty_months'])->toDateString();
        return $data;
    }
}
