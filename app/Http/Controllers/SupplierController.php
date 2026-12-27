<?php
namespace App\Http\Controllers;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $items = Supplier::withCount('purchases')
            ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w->where('name','like','%'.$request->search.'%')->orWhere('phone','like','%'.$request->search.'%')))
            ->orderBy('name')->paginate(100)->withQueryString();
        return view('suppliers.index', ['items'=>$items,'totalPayable'=>Supplier::all()->sum(fn($s)=>max($s->balance(),0))]);
    }
    public function create(): View { return view('suppliers.form',['item'=>new Supplier]); }
    public function store(Request $request): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')) $data['image']=PublicUpload::store($request->file('image'),'suppliers');
        Supplier::create($data);
        return redirect()->route('suppliers.index')->with('success','Supplier ban gaya hai.');
    }
    public function show(Supplier $supplier): View
    {
        $supplier->load(['purchases.items','payments']);
        return view('suppliers.show',['item'=>$supplier]);
    }
    public function edit(Supplier $supplier): View { return view('suppliers.form',['item'=>$supplier]); }
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $data=$this->validated($request,$supplier);
        if($request->hasFile('image')){PublicUpload::delete($supplier->image);$data['image']=PublicUpload::store($request->file('image'),'suppliers');}
        elseif($request->boolean('remove_image')){PublicUpload::delete($supplier->image);$data['image']=null;}
        $supplier->update($data);
        return redirect()->route('suppliers.index')->with('success','Supplier update ho gaya hai.');
    }
    public function destroy(Supplier $supplier): RedirectResponse
    {
        if($supplier->purchases()->exists()||$supplier->payments()->exists()) return back()->withErrors(['item'=>'Is supplier ki purchase/payment history hai, delete nahi ho sakta. Inactive kar dein.']);
        PublicUpload::delete($supplier->image); $supplier->delete();
        return redirect()->route('suppliers.index')->with('success','Supplier delete ho gaya hai.');
    }
    public function pay(Request $request, Supplier $supplier): RedirectResponse
    {
        $data=$request->validate(['amount'=>['required','numeric','min:0.01'],'payment_date'=>['required','date'],'payment_method'=>['required',Rule::in(['Cash','Bank','JazzCash','Easypaisa','Other'])],'note'=>['nullable','string','max:255']]);
        if((float)$data['amount'] > $supplier->balance()+0.001) throw ValidationException::withMessages(['amount'=>'Payment remaining balance se zyada hai. Balance: Rs '.number_format($supplier->balance(),2)]);
        SupplierPayment::create($data+['supplier_id'=>$supplier->id,'user_id'=>$request->user()->id]);
        return back()->with('success','Supplier payment save ho gayi hai.');
    }
    public function destroyPayment(Supplier $supplier, SupplierPayment $payment): RedirectResponse
    {
        abort_unless($payment->supplier_id===$supplier->id,404); $payment->delete();
        return back()->with('success','Payment delete ho gayi hai.');
    }
    private function validated(Request $request, ?Supplier $item=null): array
    {
        $data=$request->validate(['name'=>['required','string','max:255'],'phone'=>['nullable','string','max:30'],'whatsapp'=>['nullable','string','max:30'],'address'=>['nullable','string','max:255'],'opening_balance'=>['nullable','numeric','min:0'],'is_active'=>['boolean'],'image'=>['nullable','image','max:5120'],'remove_image'=>['boolean']]);
        $data['opening_balance']=$data['opening_balance']??0; $data['is_active']=$request->boolean('is_active');
        unset($data['image'],$data['remove_image']); return $data;
    }
}
