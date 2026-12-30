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
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use App\Support\CustomerLedgerPdf;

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
    public function ledger(Request $request): View|RedirectResponse
    {
        $customer = $request->filled('customer')
            ? Customer::find($request->integer('customer'))
            : Customer::orderBy('name')->first();
        if (! $customer) {
            return redirect()->route('customers.index')->with('success', 'Pehle customer add karen, phir Customer Ledger khulega.');
        }
        return view('customers.show', $this->ledgerData($request, $customer) + [
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }
    public function show(Request $request, Customer $customer): View
    {
        return view('customers.show', $this->ledgerData($request, $customer) + [
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }
    public function ledgerPdf(Request $request, Customer $customer): Response
    {
        $data = $this->ledgerData($request, $customer);
        $logo = \App\Models\Setting::get('company_logo', '');
        $data['logoPath'] = $logo ? public_path($logo) : null;
        $pdf = CustomerLedgerPdf::make($data);
        $name = 'customer-ledger-'.$customer->id.'-'.$data['from']->format('Y-m-d').'-to-'.$data['to']->format('Y-m-d').'.pdf';
        return response($pdf, 200, ['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="'.$name.'"']);
    }
    private function ledgerData(Request $request, Customer $customer): array
    {
        $customer->load(['sales.items.product','payments']);
        if ($request->filled('month')) {
            $from = Carbon::createFromFormat('Y-m', $request->month)->startOfMonth();
            $to = $from->copy()->endOfMonth();
            $month = $request->month;
        } elseif ($request->filled('from') || $request->filled('to')) {
            $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
            $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : now()->endOfMonth();
            if ($to->lt($from)) [$from,$to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
            $month = null;
        } else {
            $from = now()->startOfMonth(); $to = now()->endOfMonth(); $month = now()->format('Y-m');
        }
        $all = collect();
        foreach ($customer->sales as $sale) {
            $all->push(['date'=>$sale->sale_date,'no'=>$sale->invoice_no ?: '#'.$sale->id,'qty'=>(int)$sale->items->sum('quantity'),'memo'=>'Sales Invoice'.($sale->items->count() ? ' - '.$sale->items->map(fn($i)=>optional($i->product)->name)->filter()->unique()->implode(' / ') : ''),'debit'=>(float)$sale->total,'credit'=>0.0,'sale'=>$sale,'payment'=>null,'sort'=>1]);
            if ((float)$sale->paid_amount > 0) $all->push(['date'=>$sale->sale_date,'no'=>$sale->invoice_no ?: '#'.$sale->id,'qty'=>null,'memo'=>'Cash Received','debit'=>0.0,'credit'=>(float)$sale->paid_amount,'sale'=>$sale,'payment'=>null,'sort'=>2]);
        }
        foreach ($customer->payments as $pay) {
            $all->push(['date'=>$pay->payment_date,'no'=>'RCV-'.$pay->id,'qty'=>null,'memo'=>trim(($pay->payment_method ?: 'Cash').' Received '.($pay->note ?: '')),'debit'=>0.0,'credit'=>(float)$pay->amount,'sale'=>null,'payment'=>$pay,'sort'=>3]);
        }
        $all = $all->sortBy(fn($e)=>$e['date']->format('Y-m-d').'-'.$e['sort'])->values();
        $opening = (float)$customer->opening_balance + $all->filter(fn($e)=>$e['date']->lt($from))->sum(fn($e)=>$e['debit']-$e['credit']);
        $running = $opening; $entries = collect();
        foreach ($all->filter(fn($e)=>$e['date']->betweenIncluded($from,$to)) as $e) {
            $running = round($running + $e['debit'] - $e['credit'], 2);
            $e['running'] = $running; $entries->push($e);
        }
        return ['item'=>$customer,'entries'=>$entries,'opening'=>$opening,'from'=>$from,'to'=>$to,'month'=>$month,
            'totalDebit'=>$entries->sum('debit'),'totalCredit'=>$entries->sum('credit'),'closing'=>$running];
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
