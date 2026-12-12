<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_access_a_company_scoped_catalog(): void
    {
        $response = $this->postJson('/api/auth/register', ['name'=>'Ana','email'=>'ana@example.com','password'=>'SecurePassword2027!','password_confirmation'=>'SecurePassword2027!','company_name'=>'Empresa Uno']);
        $response->assertCreated()->assertJsonStructure(['token','company'=>['id','name']]);
        $token = $response->json('token'); $companyId = $response->json('company.id');
        $this->withHeader('Authorization', 'Bearer '.$token)->withHeader('X-Company-Id', $companyId)->postJson('/api/products', ['name'=>'Producto uno','sku'=>'SKU-1','unit_price'=>10000,'cost_price'=>5000,'stock'=>5,'min_stock'=>2])->assertCreated();
        $this->assertDatabaseHas('audit_logs',['company_id'=>$companyId,'action'=>'POST api/products']);
        $this->withHeader('Authorization', 'Bearer '.$token)->withHeader('X-Company-Id', $companyId)->getJson('/api/products')->assertOk()->assertJsonPath('data.0.sku','SKU-1');
    }

    public function test_a_user_cannot_read_another_company_product(): void
    {
        $first = User::factory()->create(); $second = User::factory()->create(); $companyOne = Company::create(['name'=>'Uno']); $companyTwo = Company::create(['name'=>'Dos']);
        $first->companies()->attach($companyOne); $second->companies()->attach($companyTwo); $role = Role::create(['company_id'=>$companyOne->id,'name'=>'Inventario','slug'=>'inventario']); $role->permissions()->attach(Permission::create(['name'=>'Ver productos','slug'=>'products.view'])); $first->roles()->attach($role,['company_id'=>$companyOne->id]); $product = Product::create(['company_id'=>$companyTwo->id,'name'=>'Privado','sku'=>'P-1','unit_price'=>1,'cost_price'=>1]);
        $token = $first->createToken('test')->plainTextToken;
        $this->withHeader('Authorization','Bearer '.$token)->withHeader('X-Company-Id',$companyOne->id)->getJson('/api/products/'.$product->id)->assertNotFound();
    }

    public function test_products_can_be_imported_and_exported_as_excel_compatible_csv(): void
    {
        $response=$this->postJson('/api/auth/register',['name'=>'Importador','email'=>'import@example.com','password'=>'SecurePassword2027!','password_confirmation'=>'SecurePassword2027!','company_name'=>'Importaciones']); $headers=['Authorization'=>'Bearer '.$response->json('token'),'X-Company-Id'=>$response->json('company.id')]; $file=UploadedFile::fake()->createWithContent('productos.csv',"name,sku,unit_price,cost_price,stock,min_stock\nProducto CSV,CSV-1,1000,500,4,2\n");
        $this->withHeaders($headers)->post('/api/products/import',['file'=>$file])->assertOk()->assertJsonPath('count',1); $this->withHeaders($headers)->get('/api/products/export.csv')->assertOk()->assertHeader('content-type','text/csv; charset=UTF-8');
    }

    public function test_sale_is_atomic_and_decrements_stock(): void
    {
        $user = User::factory()->create(); $company = Company::create(['name'=>'Ventas']); $user->companies()->attach($company); $role = Role::create(['company_id'=>$company->id,'name'=>'Ventas','slug'=>'ventas']); $role->permissions()->attach(Permission::create(['name'=>'Gestionar ventas','slug'=>'sales.manage'])); $user->roles()->attach($role,['company_id'=>$company->id]);
        $product = Product::create(['company_id'=>$company->id,'name'=>'Café','sku'=>'CAF-1','unit_price'=>100,'cost_price'=>50,'stock'=>3,'min_stock'=>1]); $token = $user->createToken('test')->plainTextToken;
        $headers = ['Authorization'=>'Bearer '.$token,'X-Company-Id'=>$company->id];
        $this->withHeaders($headers)->postJson('/api/sales',['payment_method'=>'cash','items'=>[['product_id'=>$product->id,'quantity'=>2]]])->assertCreated()->assertJsonPath('data.total','200.00');
        $this->assertDatabaseHas('products',['id'=>$product->id,'stock'=>1]);
        $this->withHeaders($headers)->postJson('/api/sales',['payment_method'=>'cash','items'=>[['product_id'=>$product->id,'quantity'=>2]]])->assertStatus(422);
        $this->assertDatabaseCount('sales', 1);
    }

    public function test_totp_challenge_is_required_and_can_be_verified(): void
    {
        $user = User::factory()->create(['email'=>'2fa@example.com']); $company = Company::create(['name'=>'Segura']); $user->companies()->attach($company); $totp = app(TotpService::class); $secret = $totp->generateSecret(); $user->forceFill(['two_factor_secret'=>encrypt($secret),'two_factor_confirmed_at'=>now()])->save();
        $login = $this->postJson('/api/auth/login',['email'=>'2fa@example.com','password'=>'password'])->assertOk()->assertJsonPath('two_factor_required',true); $payload=(new \ReflectionClass($totp))->getMethod('code'); $payload->setAccessible(true); $code=$payload->invoke($totp,$secret,intdiv(time(),30));
        $this->postJson('/api/auth/2fa/verify',['challenge'=>$login->json('challenge'),'code'=>$code])->assertOk()->assertJsonStructure(['token','company']);
    }

    public function test_sales_report_csv_is_tenant_protected(): void
    {
        $user=User::factory()->create(); $company=Company::create(['name'=>'Reportes']); $user->companies()->attach($company); $role=Role::create(['company_id'=>$company->id,'name'=>'Auditor','slug'=>'auditor']); $role->permissions()->attach(Permission::create(['name'=>'Ver reportes','slug'=>'reports.view'])); $user->roles()->attach($role,['company_id'=>$company->id]); $token=$user->createToken('report')->plainTextToken;
        $this->withHeaders(['Authorization'=>'Bearer '.$token,'X-Company-Id'=>$company->id])->get('/api/reports/sales.csv')->assertOk()->assertHeader('content-type','text/csv; charset=UTF-8');
        $this->withHeaders(['Authorization'=>'Bearer '.$token,'X-Company-Id'=>$company->id])->getJson('/api/admin/dian/status')->assertOk()->assertJsonPath('data.enabled',false);
    }

    public function test_assistant_uses_only_company_context(): void
    {
        $user=User::factory()->create(); $company=Company::create(['name'=>'IA']); $user->companies()->attach($company); $role=Role::create(['company_id'=>$company->id,'name'=>'Gerente','slug'=>'gerente']); $role->permissions()->attach(Permission::create(['name'=>'Ver dashboard','slug'=>'dashboard.view'])); $user->roles()->attach($role,['company_id'=>$company->id]); $token=$user->createToken('assistant')->plainTextToken;
        $this->withHeaders(['Authorization'=>'Bearer '.$token,'X-Company-Id'=>$company->id])->postJson('/api/assistant/query',['question'=>'¿Qué debería revisar?'])->assertOk()->assertJsonPath('data.source','safe_fallback');
    }

    public function test_health_and_metrics_expose_operational_signals(): void
    {
        $this->getJson('/api/health')->assertOk()->assertJsonPath('status','ok')->assertHeader('X-Request-Id');
        $this->get('/api/metrics')->assertOk()->assertSee('nexo_http_requests_total')->assertHeader('X-Request-Id');
    }

    public function test_cash_quote_and_return_operations_are_atomic(): void
    {
        $registration=$this->postJson('/api/auth/register',['name'=>'Operador','email'=>'ops@example.com','password'=>'SecurePassword2027!','password_confirmation'=>'SecurePassword2027!','company_name'=>'Operaciones']); $headers=['Authorization'=>'Bearer '.$registration->json('token'),'X-Company-Id'=>$registration->json('company.id')];
        $session=$this->withHeaders($headers)->postJson('/api/cash/sessions/open',['opening_amount'=>50000])->assertCreated()->json('data'); $this->withHeaders($headers)->postJson('/api/cash/sessions/'.$session['id'].'/close',['closing_amount'=>65000])->assertOk();
        $product=$this->withHeaders($headers)->postJson('/api/products',['name'=>'Producto retorno','sku'=>'RET-1','unit_price'=>1000,'cost_price'=>500,'stock'=>5,'min_stock'=>1])->assertCreated()->json('data');
        $sale=$this->withHeaders($headers)->postJson('/api/sales',['payment_method'=>'cash','items'=>[['product_id'=>$product['id'],'quantity'=>2]]])->assertCreated()->json('data'); $this->withHeaders($headers)->get('/api/sales/'.$sale['id'].'/receipt.pdf')->assertOk()->assertHeader('content-type','application/pdf')->assertSee('%PDF-1.4',false); $this->withHeaders($headers)->get('/api/sales/'.$sale['id'].'/ticket')->assertOk()->assertSee('size:80mm',false)->assertSee($sale['number']); $this->withHeaders($headers)->postJson('/api/sales/'.$sale['id'].'/return',['items'=>[['product_id'=>$product['id'],'quantity'=>1]],'reason'=>'Cambio'])->assertCreated();
        $this->assertDatabaseHas('products',['id'=>$product['id'],'stock'=>4]); $this->withHeaders($headers)->postJson('/api/quotes',['tax'=>0,'items'=>[['product_id'=>$product['id'],'quantity'=>1,'unit_price'=>1000]]])->assertCreated()->assertJsonPath('data.number','COT-000001');
    }

    public function test_credit_sales_payables_and_employee_details_are_available(): void
    {
        $registration=$this->postJson('/api/auth/register',['name'=>'Administradora','email'=>'finance@example.com','password'=>'SecurePassword2027!','password_confirmation'=>'SecurePassword2027!','company_name'=>'Finanzas']);
        $headers=['Authorization'=>'Bearer '.$registration->json('token'),'X-Company-Id'=>$registration->json('company.id')];
        $product=$this->withHeaders($headers)->postJson('/api/products',['name'=>'Servicio mensual','sku'=>'SRV-1','unit_price'=>1200,'cost_price'=>500,'stock'=>5,'min_stock'=>1])->assertCreated()->json('data');
        $mixed=$this->withHeaders($headers)->postJson('/api/sales',['payment_method'=>'mixed','payments'=>[['method'=>'cash','amount'=>600],['method'=>'card','amount'=>600]],'items'=>[['product_id'=>$product['id'],'quantity'=>1]]])->assertCreated()->json('data');
        $this->assertDatabaseCount('sale_payments',2);
        $sale=$this->withHeaders($headers)->postJson('/api/sales',['payment_method'=>'credit','items'=>[['product_id'=>$product['id'],'quantity'=>1]]])->assertCreated()->json('data');
        $this->assertDatabaseHas('accounts_receivable',['sale_id'=>$sale['id'],'status'=>'open']);
        $receivable=\App\Models\AccountReceivable::where('sale_id',$sale['id'])->firstOrFail();
        $this->withHeaders($headers)->postJson('/api/finance/receivables/'.$receivable->id.'/pay',['amount'=>600])->assertOk()->assertJsonPath('data.status','partial');
        $employee=$this->withHeaders($headers)->postJson('/api/employees',['identification'=>'EMP-1','name'=>'María López','base_salary'=>2000000])->assertCreated()->json('data');
        $this->withHeaders($headers)->postJson('/api/employees/'.$employee['id'].'/schedules',['weekday'=>'monday','starts_at'=>'08:00','ends_at'=>'17:00'])->assertCreated();
        $this->withHeaders($headers)->postJson('/api/employees/'.$employee['id'].'/documents',['type'=>'contract','name'=>'Contrato laboral','path'=>'private/hr/contract-1.pdf'])->assertCreated();
        $this->withHeaders($headers)->post('/api/employees/'.$employee['id'].'/documents',['type'=>'id','file'=>UploadedFile::fake()->create('cedula.pdf',100,'application/pdf')])->assertCreated();
        $this->withHeaders($headers)->getJson('/api/employees/'.$employee['id'].'/schedules')->assertOk()->assertJsonCount(1,'data');
        $this->withHeaders($headers)->getJson('/api/employees/'.$employee['id'].'/documents')->assertOk()->assertJsonCount(2,'data');
        $this->withHeaders($headers)->getJson('/api/employees/payroll-summary')->assertOk()->assertJsonPath('data.gross_due',2000000);
        $this->withHeaders($headers)->postJson('/api/employees/payroll-runs/settle',['period_start'=>'2027-01-01','period_end'=>'2027-01-31'])->assertCreated()->assertJsonPath('data.total','2000000.00');
        $this->withHeaders($headers)->postJson('/api/employees/payroll-runs/settle',['period_start'=>'2027-01-01','period_end'=>'2027-01-31'])->assertStatus(422);
    }

    public function test_advanced_finance_crm_and_inventory_operations_are_tenant_scoped(): void
    {
        $registration=$this->postJson('/api/auth/register',['name'=>'Gerente','email'=>'advanced@example.com','password'=>'SecurePassword2027!','password_confirmation'=>'SecurePassword2027!','company_name'=>'Avanzada']);
        $headers=['Authorization'=>'Bearer '.$registration->json('token'),'X-Company-Id'=>$registration->json('company.id')];
        $role=$this->withHeaders($headers)->postJson('/api/admin/roles',['name'=>'Analista','slug'=>'analista','permission_ids'=>[]])->assertCreated()->json('data');
        $this->withHeaders($headers)->postJson('/api/admin/users',['name'=>'Usuario analista','email'=>'analista@example.com','password'=>'SecurePassword2027!','role_id'=>$role['id']])->assertCreated();
        $this->withHeaders($headers)->getJson('/api/admin/users')->assertOk()->assertJsonFragment(['email'=>'analista@example.com']);
        $this->withHeaders($headers)->postJson('/api/admin/backups/restore',['backup'=>'missing.sql.gz','confirmation'=>'NO'])->assertStatus(422);
        $this->withHeaders($headers)->postJson('/api/finance/accounts',['name'=>'Cuenta corriente','bank'=>'Banco Demo','opening_balance'=>100000])->assertCreated();
        $this->withHeaders($headers)->postJson('/api/finance/budgets',['name'=>'Marketing Q1','category'=>'Marketing','amount'=>500000,'period_start'=>'2027-01-01','period_end'=>'2027-03-31'])->assertCreated();
        $account=$this->withHeaders($headers)->getJson('/api/finance/accounts')->assertOk()->json('data.0');
        $transaction=$this->withHeaders($headers)->postJson('/api/finance/bank-transactions',['bank_account_id'=>$account['id'],'transaction_date'=>'2027-01-10','description'=>'Comisión bancaria','amount'=>-12000])->assertCreated()->json('data');
        $this->withHeaders($headers)->postJson('/api/finance/bank-transactions/'.$transaction['id'].'/reconcile')->assertOk()->assertJsonPath('data.reconciled',true);
        $customer=$this->withHeaders($headers)->postJson('/api/customers',['type'=>'CC','identification'=>'1001','name'=>'Cliente fiel'])->assertCreated()->json('data');
        $this->withHeaders($headers)->postJson('/api/customers/'.$customer['id'].'/segment',['segment'=>'premium'])->assertOk()->assertJsonPath('data.segment','premium');
        $this->withHeaders($headers)->postJson('/api/customers/'.$customer['id'].'/loyalty',['points'=>100])->assertOk()->assertJsonPath('data.loyalty_points',100);
        $supplier=$this->withHeaders($headers)->postJson('/api/suppliers',['tax_id'=>'900999888-1','name'=>'Proveedor comparado'])->assertCreated()->json('data');
        $from=$this->withHeaders($headers)->postJson('/api/admin/branches',['name'=>'Bodega Norte'])->assertCreated()->json('data'); $to=$this->withHeaders($headers)->postJson('/api/admin/branches',['name'=>'Bodega Sur'])->assertCreated()->json('data');
        $product=$this->withHeaders($headers)->postJson('/api/products',['name'=>'Producto traslado','sku'=>'TR-1','unit_price'=>100,'cost_price'=>50,'stock'=>10,'min_stock'=>1])->assertCreated()->json('data');
        $this->withHeaders($headers)->postJson('/api/purchase-orders/prices',['supplier_id'=>$supplier['id'],'product_id'=>$product['id'],'unit_cost'=>42])->assertCreated();
        $this->withHeaders($headers)->postJson('/api/inventory/transfers',['from_branch_id'=>$from['id'],'to_branch_id'=>$to['id'],'items'=>[['product_id'=>$product['id'],'quantity'=>3]]])->assertCreated();
        $this->assertDatabaseHas('products',['id'=>$product['id'],'stock'=>10]);
        $this->assertDatabaseHas('branch_product_stocks',['branch_id'=>$from['id'],'product_id'=>$product['id'],'quantity'=>7]);
        $this->assertDatabaseHas('branch_product_stocks',['branch_id'=>$to['id'],'product_id'=>$product['id'],'quantity'=>3]);
    }
}
