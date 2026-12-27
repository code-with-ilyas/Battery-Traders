<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockLocation;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class ProductController extends Controller {
 public function index(Request $request): View {
  $products = Product::with(['brand','category'])
   ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w
     ->where('name','like','%'.$request->search.'%')
     ->orWhere('model','like','%'.$request->search.'%')
     ->orWhere('sku','like','%'.$request->search.'%')
     ->orWhere('barcode','like','%'.$request->search.'%')
     ->orWhereHas('brand',fn($b)=>$b->where('name','like','%'.$request->search.'%'))))
   ->when($request->filled('brand_id'), fn($q)=>$q->where('brand_id',$request->brand_id))
   ->when($request->filled('category_id'), fn($q)=>$q->where('category_id',$request->category_id))
   ->when($request->filter==='low', fn($q)=>$q->where('is_active',true)->whereColumn('current_stock','<=','min_stock'))
   ->orderBy('name')->paginate(100)->withQueryString();
  return view('products.index', ['products'=>$products,'brands'=>Brand::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]);
 }
 public function create(): View { return view('products.form', $this->formData(new Product)); }
 public function store(Request $request, InventoryService $inventory): RedirectResponse {
  $data=$this->validated($request);
  $opening=(int)($data['opening_stock']??0); unset($data['opening_stock']);
  if (empty($data['sku'])) $data['sku']=$this->nextSku();
  if ($request->hasFile('image')) $data['image']=$this->uploadImage($request);
  $product=Product::create($data);
  if ($opening>0) $inventory->move($product,'opening',$opening,StockLocation::main(),'Opening stock',$request->user());
  return redirect()->route('products.index')->with('success','Product ban gaya hai.');
 }
 public function show(Product $product): View {
  $product->load(['brand','category','locationStocks.location','serials']);
  $transactions=$product->transactions()->with(['location','user'])->paginate(100);
  return view('products.show', compact('product','transactions'));
 }
 public function edit(Product $product): View { return view('products.form', $this->formData($product)); }
 public function update(Request $request, Product $product): RedirectResponse {
  $data=$this->validated($request,$product); unset($data['opening_stock']);
  if (empty($data['sku'])) $data['sku']=$product->sku;
  if ($request->hasFile('image')) $data['image']=$this->uploadImage($request);
  $product->update($data);
  return redirect()->route('products.index')->with('success','Product update ho gaya hai.');
 }
 public function destroy(Product $product): RedirectResponse {
  if ($product->transactions()->exists() || $product->current_stock!==0) {
   return back()->withErrors(['product'=>'Is product ki stock history hai, delete nahi hoga. Isay inactive kar dein.']);
  }
  $product->delete();
  return redirect()->route('products.index')->with('success','Product delete ho gaya hai.');
 }
 private function formData(Product $product): array {
  return ['product'=>$product,'brands'=>Brand::where('is_active',true)->orderBy('name')->get(),
   'categories'=>Category::where('is_active',true)->orderBy('name')->get()];
 }
 private function nextSku(): string {
  $n=Product::count()+1;
  do { $sku='SBT-'.str_pad((string)$n,3,'0',STR_PAD_LEFT); $n++; } while (Product::where('sku',$sku)->exists());
  return $sku;
 }
 private function uploadImage(Request $request): string {
  $file=$request->file('image');
  $dir=public_path('uploads/products');
  if (!is_dir($dir)) mkdir($dir,0755,true);
  $name=time().'-'.Str::random(8).'.'.$file->getClientOriginalExtension();
  $file->move($dir,$name);
  return 'uploads/products/'.$name;
 }
 private function validated(Request $request, ?Product $product=null): array {
  $data=$request->validate([
   'brand_id'=>['required','exists:brands,id'],
   'category_id'=>['required','exists:categories,id'],
   'name'=>['required','string','max:255'],
   'model'=>['nullable','string','max:255'],
   'type'=>['required','string','max:100'],
   'ampere_ah'=>['nullable','numeric','min:0'],
   'voltage'=>['nullable','numeric','min:0'],
   'technology'=>['nullable','string','max:100'],
   'specifications'=>['nullable','string'],
   'sku'=>['nullable','string','max:100',Rule::unique('products','sku')->ignore($product?->id)],
   'barcode'=>['nullable','string','max:100',Rule::unique('products','barcode')->ignore($product?->id)],
   'serial_tracking'=>['boolean'],
   'purchase_price'=>['required','numeric','min:0'],
   'retail_price'=>['required','numeric','min:0'],
   'wholesale_price'=>['nullable','numeric','min:0'],
   'min_stock'=>['nullable','integer','min:0'],
   'warranty_months'=>['nullable','integer','min:0'],
   'opening_stock'=>['nullable','integer','min:0'],
   'image'=>['nullable','image','max:5120'],
   'is_active'=>['boolean'],
  ]);
  foreach (['wholesale_price','min_stock','warranty_months'] as $k) $data[$k]=$data[$k]??0;
  $data['serial_tracking']=$request->boolean('serial_tracking');
  $data['is_active']=$request->boolean('is_active');
  unset($data['image']);
  return $data;
 }
}
