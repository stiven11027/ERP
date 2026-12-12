<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Facades\Artisan;
class AdminController extends Controller
{
    public function company(Request $request){return response()->json(['data'=>$request->user()->companies()->whereKey($request->attributes->get('company_id'))->firstOrFail()]);}
    public function updateCompany(Request $request){$company=$request->user()->companies()->whereKey($request->attributes->get('company_id'))->firstOrFail();$data=$request->validate(['name'=>['sometimes','string','max:160'],'legal_name'=>['nullable','string','max:180'],'tax_id'=>['nullable','string','max:40'],'currency'=>['sometimes','string','size:3'],'timezone'=>['sometimes','timezone'],'settings'=>['array']]);$company->update($data);return response()->json(['data'=>$company->fresh()]);}
    public function branches(Request $request){return response()->json(['data'=>Branch::where('company_id',$request->attributes->get('company_id'))->where('active',true)->get()]);}
    public function storeBranch(Request $request){$data=$request->validate(['name'=>['required','string','max:120'],'address'=>['nullable','string','max:240']]);return response()->json(['data'=>Branch::create([...$data,'company_id'=>$request->attributes->get('company_id')])],201);}
    public function roles(Request $request){return response()->json(['data'=>Role::where('company_id',$request->attributes->get('company_id'))->with('permissions')->get()]);}
    public function users(Request $request){$companyId=$request->attributes->get('company_id');return response()->json(['data'=>User::whereHas('companies',fn($q)=>$q->whereKey($companyId))->with(['roles'=>fn($q)=>$q->wherePivot('company_id',$companyId)])->latest()->paginate(min($request->integer('per_page',25),100))]);}
    public function storeUser(Request $request){$companyId=$request->attributes->get('company_id');$data=$request->validate(['name'=>['required','string','max:120'],'email'=>['required','email','unique:users,email'],'password'=>['required','string','min:12'],'role_id'=>['nullable','exists:roles,id']]);$user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);$user->companies()->attach($companyId);if(!empty($data['role_id'])){abort_unless(Role::where('company_id',$companyId)->whereKey($data['role_id'])->exists(),422,'El rol no pertenece a la empresa.');$user->roles()->attach($data['role_id'],['company_id'=>$companyId]);}return response()->json(['data'=>$user->fresh()],201);}
    public function storeRole(Request $request){$companyId=$request->attributes->get('company_id');$data=$request->validate(['name'=>['required','string','max:100'],'slug'=>['required','string','max:100'],'permission_ids'=>['array'],'permission_ids.*'=>['integer','exists:permissions,id']]);$role=Role::create(['company_id'=>$companyId,'name'=>$data['name'],'slug'=>$data['slug']]);$role->permissions()->sync($data['permission_ids']??[]);return response()->json(['data'=>$role->load('permissions')],201);}
    public function assignRole(Request $request,User $user){$companyId=$request->attributes->get('company_id');abort_unless($user->companies()->whereKey($companyId)->exists(),404);$data=$request->validate(['role_id'=>['required','exists:roles,id']]);abort_unless(Role::where('company_id',$companyId)->whereKey($data['role_id'])->exists(),422,'El rol no pertenece a la empresa.');$user->roles()->wherePivot('company_id',$companyId)->detach();$user->roles()->attach($data['role_id'],['company_id'=>$companyId]);return response()->json(['data'=>$user->load('roles')]);}
    public function backups(){ $files=glob(storage_path('app/backups/*.gz')) ?: []; return response()->json(['data'=>array_map(fn($file)=>['name'=>basename($file),'size'=>filesize($file),'modified'=>date(DATE_ATOM,filemtime($file))],$files)]); }
    public function createBackup(){ Artisan::call('nexo:backup-database'); return response()->json(['message'=>'Copia de seguridad generada']); }
    public function restoreBackup(Request $request){$data=$request->validate(['backup'=>['required','string','max:180'],'confirmation'=>['required','in:RESTORE']]);$exit=Artisan::call('nexo:restore-database',['backup'=>$data['backup'],'--confirm'=>$data['confirmation']]);abort_if($exit!==0,422,'No se pudo restaurar la copia.');return response()->json(['message'=>'Copia restaurada']);}
}
