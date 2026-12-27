<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\OldBattery;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OldBatteryController extends Controller
{
    public function index(Request $request): View
    {
        $items=OldBattery::with(['customer','sale'])
            ->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))
            ->when($request->filled('search'),fn($q)=>$q->where(fn($w)=>$w
                ->where('brand_name','like','%'.$request->search.'%')
                ->orWhere('model','like','%'.$request->search.'%')
                ->orWhere('condition','like','%'.$request->search.'%')
                ->orWhereHas('customer',fn($s)=>$s->where('name','like','%'.$request->search.'%')->orWhere('phone','like','%'.$request->search.'%'))
                ->orWhereHas('sale',fn($s)=>$s->where('invoice_no','like','%'.$request->search.'%'))))
            ->latest('received_date')->latest('id')->paginate(100)->withQueryString();
        $inStock=OldBattery::where('status','in_stock');
        return view('old-batteries.index',[
            'items'=>$items,
            'stockQty'=>(int)(clone $inStock)->sum('quantity'),
            'stockValue'=>(float)(clone $inStock)->sum('exchange_value'),
            'soldProfit'=>(float)OldBattery::where('status','sold')->selectRaw('SUM(sold_amount-exchange_value) as v')->value('v'),
            'status'=>$request->status,
        ]);
    }
    public function create(): View
    {
        return view('old-batteries.form',['item'=>new OldBattery(['received_date'=>now(),'quantity'=>1,'condition'=>'Used']),'customers'=>Customer::orderBy('name')->get()]);
    }
    public function store(Request $request): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')) $data['image']=PublicUpload::store($request->file('image'),'old-batteries');
        OldBattery::create($data+['user_id'=>$request->user()->id,'status'=>'in_stock']);
        return redirect()->route('old-batteries.index')->with('success','Old battery stock mein add ho gayi hai.');
    }
    public function edit(OldBattery $oldBattery): View
    {
        return view('old-batteries.form',['item'=>$oldBattery,'customers'=>Customer::orderBy('name')->get()]);
    }
    public function update(Request $request, OldBattery $oldBattery): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')){PublicUpload::delete($oldBattery->image);$data['image']=PublicUpload::store($request->file('image'),'old-batteries');}
        elseif($request->boolean('remove_image')){PublicUpload::delete($oldBattery->image);$data['image']=null;}
        $oldBattery->update($data);
        return redirect()->route('old-batteries.index')->with('success','Old battery update ho gayi hai.');
    }
    public function sellForm(OldBattery $oldBattery): View
    {
        if($oldBattery->isSold()) throw ValidationException::withMessages(['sold_amount'=>'Ye old battery pehle hi sold hai.']);
        return view('old-batteries.sell',['item'=>$oldBattery->load(['customer','sale'])]);
    }
    public function sell(Request $request, OldBattery $oldBattery): RedirectResponse
    {
        if($oldBattery->isSold()) throw ValidationException::withMessages(['sold_amount'=>'Ye old battery pehle hi sold hai.']);
        $data=$request->validate([
            'sold_amount'=>['required','numeric','min:0'],
            'sold_date'=>['required','date'],
            'sold_note'=>['nullable','string','max:255'],
        ]);
        $oldBattery->update($data+['status'=>'sold']);
        $profit=$oldBattery->fresh()->profit();
        return redirect()->route('old-batteries.index')->with('success','Old battery sold ho gayi. Profit/Loss: Rs '.number_format($profit));
    }
    public function destroy(OldBattery $oldBattery): RedirectResponse
    {
        if($oldBattery->sale_id) throw ValidationException::withMessages(['old_battery'=>'Exchange wali old battery yahan se delete nahi hogi — pehle us ki sale delete karen.']);
        PublicUpload::delete($oldBattery->image);
        $oldBattery->delete();
        return redirect()->route('old-batteries.index')->with('success','Old battery delete ho gayi hai.');
    }
    private function validated(Request $request): array
    {
        $data=$request->validate([
            'customer_id'=>['nullable','exists:customers,id'],
            'received_date'=>['required','date'],
            'brand_name'=>['nullable','string','max:100'],
            'model'=>['nullable','string','max:100'],
            'condition'=>['required',Rule::in(['Good','Used','Weak','Dead','Damaged'])],
            'plates'=>['nullable','string','max:50'],
            'weight'=>['nullable','numeric','min:0'],
            'quantity'=>['required','integer','min:1'],
            'exchange_value'=>['required','numeric','min:0'],
            'image'=>['nullable','image','max:5120'],
            'remove_image'=>['boolean'],
            'note'=>['nullable','string','max:255'],
        ]);
        unset($data['image'],$data['remove_image']);
        return $data;
    }
}
