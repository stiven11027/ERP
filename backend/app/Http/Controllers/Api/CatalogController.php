<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
class CatalogController extends Controller
{
    public function categories(Request $request){return response()->json(['data'=>Category::where('company_id',$request->attributes->get('company_id'))->where('active',true)->orderBy('name')->get()]);}
    public function storeCategory(Request $request){$companyId=$request->attributes->get('company_id');$data=$request->validate(['name'=>['required','string','max:100']]);abort_if(Category::where('company_id',$companyId)->where('name',$data['name'])->exists(),422,'La categoría ya existe.');return response()->json(['data'=>Category::create([...$data,'company_id'=>$companyId])],201);}
    public function brands(Request $request){return response()->json(['data'=>Brand::where('company_id',$request->attributes->get('company_id'))->where('active',true)->orderBy('name')->get()]);}
    public function storeBrand(Request $request){$companyId=$request->attributes->get('company_id');$data=$request->validate(['name'=>['required','string','max:100']]);abort_if(Brand::where('company_id',$companyId)->where('name',$data['name'])->exists(),422,'La marca ya existe.');return response()->json(['data'=>Brand::create([...$data,'company_id'=>$companyId])],201);}
}
