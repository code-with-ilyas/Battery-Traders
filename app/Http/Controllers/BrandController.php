<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class BrandController extends Controller {
 public function index(Request $request): View {
  $items = Brand::withCount('products')
   ->when($request->filled('search'), fn($q)=>$q->where('name','like','%'.$request->search.'%'))
   ->orderBy('name')->paginate(100)->withQueryString();
  return view('brands.index', compact('items'));
 }
 public function create(): View { return view('brands.form', ['item'=>new Brand]); }
 public function store(Request $request): RedirectResponse {
  Brand::create($this->validated($request));
  return redirect()->route('brands.index')->with('success','Brand ban gaya hai.');
 }
 public function edit(Brand $item): View { return view('brands.form', compact('item')); }
 public function update(Request $request, Brand $item): RedirectResponse {
  $item->update($this->validated($request,$item));
  return redirect()->route('brands.index')->with('success','Brand update ho gaya hai.');
 }
 public function destroy(Brand $item): RedirectResponse {
  if ($item->products()->exists()) return back()->withErrors(['item'=>'Is brand ke products hain, pehle woh change karen ya isay inactive kar dein.']);
  $item->delete();
  return redirect()->route('brands.index')->with('success','Brand delete ho gaya hai.');
 }
 private function validated(Request $request, ?Brand $item=null): array {
  $data=$request->validate([
   'name'=>['required','string','max:255',Rule::unique('brands','name')->ignore($item?->id)],
   'description'=>['nullable','string','max:255'],
   'is_active'=>['boolean'],
  ]);
  $data['is_active']=$request->boolean('is_active');
  return $data;
 }
}
