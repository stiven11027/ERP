<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\AuditLog;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::forCompany($request->attributes->get('company_id'))->with(['category','brand'])->where('active', true);
        if ($search = $request->string('search')->trim()->toString()) $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%")->orWhere('barcode', $search));
        if ($request->boolean('low_stock')) $query->whereColumn('stock', '<=', 'min_stock');
        return ProductResource::collection($query->orderBy('name')->paginate(min($request->integer('per_page', 25), 100)));
    }

    public function store(StoreProductRequest $request)
    {
        $companyId = $request->attributes->get('company_id');
        $data = $request->validated();
        abort_if(Product::where('company_id', $companyId)->where('sku', $data['sku'])->exists(), 422, 'El SKU ya existe en esta empresa.');
        if (!empty($data['category_id'])) abort_unless(\App\Models\Category::where('company_id', $companyId)->whereKey($data['category_id'])->exists(), 422, 'La categoría no pertenece a la empresa.');
        if (!empty($data['brand_id'])) abort_unless(\App\Models\Brand::where('company_id', $companyId)->whereKey($data['brand_id'])->exists(), 422, 'La marca no pertenece a la empresa.');
        $product = DB::transaction(function () use ($data, $companyId, $request) {
            $product = Product::create([...$data, 'company_id' => $companyId]);
            if (($data['stock'] ?? 0) > 0) InventoryMovement::create(['company_id' => $companyId, 'product_id' => $product->id, 'user_id' => $request->user()->id, 'type' => 'initial', 'quantity' => $product->stock, 'reference' => 'ALTA']);
            AuditLog::create(['company_id' => $companyId, 'user_id' => $request->user()->id, 'action' => 'product.created', 'auditable_type' => Product::class, 'auditable_id' => $product->id]);
            return $product;
        });
        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    public function show(Request $request, Product $product) { abort_unless($product->company_id === $request->attributes->get('company_id'), 404); return response()->json(['data' => $product->load('category')]); }

    public function update(UpdateProductRequest $request, Product $product)
    {
        abort_unless($product->company_id === $request->attributes->get('company_id'), 404);
        $data = $request->validated();
        $product->update($data); AuditLog::create(['company_id' => $product->company_id, 'user_id' => $request->user()->id, 'action' => 'product.updated', 'auditable_type' => Product::class, 'auditable_id' => $product->id]);
        return new ProductResource($product->fresh());
    }

    public function destroy(Request $request, Product $product) { abort_unless($product->company_id === $request->attributes->get('company_id'), 404); $product->delete(); AuditLog::create(['company_id' => $product->company_id, 'user_id' => $request->user()->id, 'action' => 'product.deleted', 'auditable_type' => Product::class, 'auditable_id' => $product->id]); return response()->noContent(); }

    public function export(Request $request)
    {
        $products = Product::forCompany($request->attributes->get('company_id'))->where('active', true)->orderBy('name')->cursor();
        return response()->streamDownload(function () use ($products) { $handle=fopen('php://output','w'); fprintf($handle,"\xEF\xBB\xBF"); fputcsv($handle,['name','sku','barcode','unit_price','cost_price','stock','min_stock']); foreach($products as $product) fputcsv($handle,[$product->name,$product->sku,$product->barcode,$product->unit_price,$product->cost_price,$product->stock,$product->min_stock]); fclose($handle); }, 'nexo-productos.csv', ['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    public function import(Request $request)
    {
        $request->validate(['file'=>['required','file','mimes:csv,txt','max:5120']]); $companyId=$request->attributes->get('company_id'); $handle=fopen($request->file('file')->getRealPath(),'r'); $headers=array_map(fn($header)=>strtolower(trim((string)$header)), fgetcsv($handle)); $required=['name','sku','unit_price','cost_price','stock','min_stock']; abort_unless(count(array_diff($required,$headers))===0,422,'El CSV debe incluir: '.implode(', ',$required)); $count=0;
        DB::transaction(function () use ($handle,$headers,$companyId,&$count) { while (($row=fgetcsv($handle)) !== false) { if (count(array_filter($row,fn($value)=>$value!==null && trim((string)$value)!==''))===0) continue; $data=array_combine($headers,$row); Product::updateOrCreate(['company_id'=>$companyId,'sku'=>trim($data['sku'])],['name'=>trim($data['name']),'barcode'=>$data['barcode']??null,'unit_price'=>(float)$data['unit_price'],'cost_price'=>(float)$data['cost_price'],'stock'=>max(0,(int)$data['stock']),'min_stock'=>max(0,(int)$data['min_stock']),'active'=>true]); $count++; } fclose($handle); });
        return response()->json(['message'=>'Productos importados.','count'=>$count]);
    }
}
