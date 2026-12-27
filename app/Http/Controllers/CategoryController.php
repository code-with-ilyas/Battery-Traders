<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class CategoryController extends Controller {
 public function index(Request $request): View {
  $items = Category::withCount('products')
   ->when($request->filled('search'), fn($q)=>$q->where('name','like','%'.$request->search.'%'))
   ->orderBy('name')->paginate(100)->withQueryString();
  return view('categories.index', compact('items'));
 }
 public function create(): View { return view('categories.form', ['item'=>new Category]); }
 public function store(Request $request): RedirectResponse {
  Category::create($this->validated($request));
  return redirect()->route('categories.index')->with('success','Category ban gaya hai.');
 }
 public function edit(Category $item): View { return view('categories.form', compact('item')); }
 public function update(Request $request, Category $item): RedirectResponse {
  $item->update($this->validated($request,$item));
  return redirect()->route('categories.index')->with('success','Category update ho gaya hai.');
 }
 public function destroy(Category $item): RedirectResponse {
  if ($item->products()->exists()) return back()->withErrors(['item'=>'Is category ke products hain, pehle woh change karen ya isay inactive kar dein.']);
  $item->delete();
  return redirect()->route('categories.index')->with('success','Category delete ho gaya hai.');
 }
 private function validated(Request $request, ?Category $item=null): array {
  $data=$request->validate([
   'name'=>['required','string','max:255',Rule::unique('categories','name')->ignore($item?->id)],
   'description'=>['nullable','string','max:255'],
   'is_active'=>['boolean'],
  ]);
  $data['is_active']=$request->boolean('is_active');
  return $data;
 }
}
