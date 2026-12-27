<?php
namespace App\Http\Controllers;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\StockLocation;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class InventoryController extends Controller {
 public function index(Request $request): View {
  $products=Product::with(['brand','category','locationStocks.location'])
   ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w
     ->where('name','like','%'.$request->search.'%')->orWhere('sku','like','%'.$request->search.'%')
     ->orWhere('barcode','like','%'.$request->search.'%')
     ->orWhereHas('brand',fn($b)=>$b->where('name','like','%'.$request->search.'%'))))
   ->when($request->filter==='low', fn($q)=>$q->where('is_active',true)->whereColumn('current_stock','<=','min_stock'))
   ->when($request->filter==='damaged', fn($q)=>$q->where('damaged_stock','>',0))
   ->when($request->filter==='returned', fn($q)=>$q->where('returned_stock','>',0))
   ->orderBy('name')->paginate(100)->withQueryString();
  $history=InventoryTransaction::with(['product','location','user'])->latest()->paginate(100,['*'],'history_page');
  return view('inventory.index', [
   'products'=>$products,'history'=>$history,'locations'=>StockLocation::orderBy('name')->get(),
   'allProducts'=>Product::where('is_active',true)->orderBy('name')->get(),
   'totalStock'=>(int)Product::sum('current_stock'),
   'stockValue'=>(float)Product::selectRaw('SUM(current_stock*purchase_price) as v')->value('v'),
   'lowCount'=>Product::where('is_active',true)->whereColumn('current_stock','<=','min_stock')->count(),
   'damagedTotal'=>(int)Product::sum('damaged_stock'),
   'returnedTotal'=>(int)Product::sum('returned_stock'),
  ]);
 }
 public function move(Request $request, InventoryService $inventory): RedirectResponse {
  $data=$request->validate([
   'product_id'=>['required','exists:products,id'],
   'type'=>['required',Rule::in(['opening','receiving','issuing','damaged','returned','adjustment','physical'])],
   'quantity'=>['required','integer'],
   'stock_location_id'=>['nullable','exists:stock_locations,id'],
   'note'=>['nullable','string','max:255'],
   'allow_negative'=>['boolean'],
  ]);
  if ($data['type']!=='adjustment' && $data['quantity']<0) {
   return back()->withErrors(['quantity'=>'Quantity negative nahi ho sakti.'])->withInput();
  }
  $allow=$request->boolean('allow_negative') && $request->user()->can('inventory.adjust');
  $inventory->move(Product::findOrFail($data['product_id']),$data['type'],(int)$data['quantity'],
   isset($data['stock_location_id'])?StockLocation::find($data['stock_location_id']):null,
   $data['note']??null,$request->user(),$allow);
  return back()->with('success','Stock update ho gaya hai.');
 }
 public function transfer(Request $request, InventoryService $inventory): RedirectResponse {
  $data=$request->validate([
   'product_id'=>['required','exists:products,id'],
   'from_location_id'=>['required','exists:stock_locations,id'],
   'to_location_id'=>['required','exists:stock_locations,id'],
   'quantity'=>['required','integer','min:1'],
   'note'=>['nullable','string','max:255'],
  ]);
  $inventory->transfer(Product::findOrFail($data['product_id']),
   StockLocation::findOrFail($data['from_location_id']),StockLocation::findOrFail($data['to_location_id']),
   (int)$data['quantity'],$data['note']??null,$request->user());
  return back()->with('success','Stock transfer ho gaya hai.');
 }
 public function storeLocation(Request $request): RedirectResponse {
  $data=$request->validate(['name'=>['required','string','max:255','unique:stock_locations,name']]);
  StockLocation::create($data+['is_active'=>true]);
  return back()->with('success','Location ban gayi hai.');
 }
 public function storeSerial(Request $request, Product $product): RedirectResponse {
  $data=$request->validate([
   'serial_number'=>['required','string','max:255','unique:product_serials,serial_number'],
   'status'=>['nullable',Rule::in(['in_stock','sold','damaged','returned'])],
   'note'=>['nullable','string','max:255'],
  ]);
  $product->serials()->create($data+['status'=>$data['status']??'in_stock']);
  return back()->with('success','Serial number add ho gaya hai.');
 }
 public function updateSerial(Request $request, ProductSerial $serial): RedirectResponse {
  $data=$request->validate(['status'=>['required',Rule::in(['in_stock','sold','damaged','returned'])]]);
  $serial->update($data);
  return back()->with('success','Serial status update ho gaya hai.');
 }
}
