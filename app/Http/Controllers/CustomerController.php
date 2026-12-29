<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $items = Customer::withCount('sales')
            ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w->where('name','like','%'.$request->search.'%')->orWhere('whatsapp','like','%'.$request->search.'%')->orWhere('phone','like','%'.$request->search.'%')))
            ->orderBy('name')->paginate(100)->withQueryString();
        return view('customers.index', ['items'=>$items,'totalReceivable'=>Customer::all()->sum(fn($s)=>max($s->balance(),0))]);
    }
    public function create(): View { return view('customers.form',['item'=>new Customer]); }
    public function store(Request $request): RedirectResponse
    {
        $data=$this->validated($request);
        if($request->hasFile('image')) $data['image']=PublicUpload::store($request->file('image'),'customers');
        Customer::create($data);
        return redirect()->route('customers.index')->with('success','Customer ban gaya hai.');
    }
    public function show(Customer $customer): View
    {
        $customer->load(['sales.items','payments']);
        return view('customers.show',['item'=>$customer]);
    }
    public function edit(Customer $customer): View { return view('customers.form',['item'=>$customer]); }
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data=$this->validated($request,$customer);
        if($request->hasFile('image')){PublicUpload::delete($customer->image);$data['image']=PublicUpload::store($request->file('image'),'customers');}
        elseif($request->boolean('remove_image')){PublicUpload::delete($customer->image);$data['image']=null;}
        $customer->update($data);
        return redirect()->route('customers.index')->with('success','Customer update ho gaya hai.');
    }
    public function destroy(Customer $customer): RedirectResponse
    {
        if($customer->sales()->exists()||$customer->payments()->exists()) return back()->withErrors(['item'=>'Is customer ki sale/payment history hai, delete nahi ho sakta. Inactive kar dein.']);
        PublicUpload::delete($customer->image); $customer->delete();
        return redirect()->route('customers.index')->with('success','Customer delete ho gaya hai.');
    }
    public function pay(Request $request, Customer $customer): RedirectResponse
    {
        $data=$request->validate(['amount'=>['required','numeric','min:0.01'],'payment_date'=>['required','date'],'payment_method'=>['required',Rule::in(['Cash','Bank','JazzCash','Easypaisa','Other'])],'note'=>['nullable','string','max:255']]);
        if((float)$data['amount'] > $customer->balance()+0.001) throw ValidationException::withMessages(['amount'=>'Payment remaining balance se zyada hai. Balance: Rs '.number_format($customer->balance(),2)]);
        CustomerPayment::create($data+['customer_id'=>$customer->id,'user_id'=>$request->user()->id]);
        return back()->with('success','Customer payment save ho gayi hai.');
    }
    public function destroyPayment(Customer $customer, CustomerPayment $payment): RedirectResponse
    {
        abort_unless($payment->customer_id===$customer->id,404); $payment->delete();
        return back()->with('success','Payment delete ho gayi hai.');
    }
    private function validated(Request $request, ?Customer $item=null): array
    {
        $data=$request->validate(['name'=>['required','string','max:255'],'whatsapp'=>['nullable','string','max:30'],'address'=>['nullable','string','max:255'],'opening_balance'=>['nullable','numeric','min:0'],'is_active'=>['boolean'],'image'=>['nullable','image','max:5120'],'remove_image'=>['boolean']]);
        $data['phone']=$data['whatsapp']??null; $data['opening_balance']=$data['opening_balance']??0; $data['is_active']=$request->boolean('is_active');
        unset($data['image'],$data['remove_image']); return $data;
    }
}
