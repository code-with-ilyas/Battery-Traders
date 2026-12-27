<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class ExpenseController extends Controller
{
 public function index(Request $request): View
 {
  $items=Expense::with('user')
   ->when($request->filled('search'),function($q) use ($request){
    $s='%'.$request->search.'%';
    $q->where(fn($w)=>$w->where('title','like',$s)->orWhere('category','like',$s)->orWhere('description','like',$s));
   })
   ->when($request->filled('category'),fn($q)=>$q->where('category',$request->category))
   ->when($request->filled('from'),fn($q)=>$q->whereDate('expense_date','>=',$request->from))
   ->when($request->filled('to'),fn($q)=>$q->whereDate('expense_date','<=',$request->to))
   ->latest('expense_date')->latest('id')->paginate(100)->withQueryString();
  return view('expenses.index',[
   'items'=>$items,
   'categories'=>Expense::CATEGORIES,
   'category'=>$request->category,
   'todayTotal'=>(float)Expense::whereDate('expense_date',today())->sum('amount'),
   'monthTotal'=>(float)Expense::whereBetween('expense_date',[today()->startOfMonth(),today()->endOfMonth()])->sum('amount'),
   'total'=>(float)Expense::sum('amount'),
  ]);
 }
 public function create(): View { return view('expenses.form',['item'=>new Expense,'categories'=>Expense::CATEGORIES,'methods'=>Expense::PAYMENT_METHODS]); }
 public function store(Request $request): RedirectResponse
 {
  $data=$this->validated($request);
  $data['user_id']=$request->user()->id;
  if($request->hasFile('image')) $data['image']=PublicUpload::store($request->file('image'),'expenses');
  Expense::create($data);
  return redirect()->route('expenses.index')->with('success','Expense save ho gaya.');
 }
 public function edit(Expense $expense): View { return view('expenses.form',['item'=>$expense,'categories'=>Expense::CATEGORIES,'methods'=>Expense::PAYMENT_METHODS]); }
 public function update(Request $request,Expense $expense): RedirectResponse
 {
  $data=$this->validated($request);
  if($request->boolean('remove_image')){ PublicUpload::delete($expense->image); $data['image']=null; }
  if($request->hasFile('image')){ PublicUpload::delete($expense->image); $data['image']=PublicUpload::store($request->file('image'),'expenses'); }
  $expense->update($data);
  return redirect()->route('expenses.index')->with('success','Expense update ho gaya.');
 }
 public function destroy(Expense $expense): RedirectResponse
 {
  PublicUpload::delete($expense->image);
  $expense->delete();
  return back()->with('success','Expense delete ho gaya.');
 }
 private function validated(Request $request): array
 {
  return $request->validate([
   'category'=>['required',Rule::in(Expense::CATEGORIES)],
   'title'=>['nullable','string','max:255'],
   'expense_date'=>['required','date'],
   'amount'=>['required','numeric','min:0.01'],
   'payment_method'=>['required',Rule::in(Expense::PAYMENT_METHODS)],
   'description'=>['nullable','string','max:255'],
   'image'=>['nullable','image','max:5120'],
  ]);
 }
}
