<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(['email' => 'demo@nexo.test'], ['name' => 'Juan Rodríguez', 'password' => Hash::make('NexoDemo2027!')]);
        $company = Company::updateOrCreate(['name' => 'Arca Comercial'], ['legal_name' => 'Arca Comercial S.A.S.', 'tax_id' => '901234567-8']);
        $user->companies()->syncWithoutDetaching([$company->id => ['is_owner' => true]]);
        $roleNames = ['superadministrador'=>'Superadministrador','administrador'=>'Administrador empresarial','gerente'=>'Gerente','contador'=>'Contador','vendedor'=>'Vendedor','cajero'=>'Cajero','inventarios'=>'Encargado de inventarios','recursos-humanos'=>'Recursos humanos','auditor'=>'Auditor'];
        $permissions = collect(['dashboard.view','products.view','products.manage','customers.manage','suppliers.manage','sales.manage','finance.view','reports.view','users.manage','audit.view'])->map(fn ($slug) => Permission::firstOrCreate(['slug'=>$slug], ['name'=>ucwords(str_replace(['.','-'], ' ', $slug))]));
        foreach ($roleNames as $slug => $name) { $role = Role::firstOrCreate(['company_id' => $company->id, 'slug' => $slug], ['name' => $name]); $role->permissions()->syncWithoutDetaching($permissions->pluck('id')); }
        $adminRole = Role::where('company_id',$company->id)->where('slug','administrador')->first(); $user->roles()->syncWithoutDetaching([$adminRole->id => ['company_id' => $company->id]]);
        $food = Category::firstOrCreate(['company_id' => $company->id, 'name' => 'Alimentos']);
        $home = Category::firstOrCreate(['company_id' => $company->id, 'name' => 'Hogar']);
        Product::updateOrCreate(['company_id' => $company->id, 'sku' => 'CAF-001'], ['category_id' => $food->id, 'name' => 'Café orgánico Sierra', 'unit_price' => 28500, 'cost_price' => 16000, 'stock' => 248, 'min_stock' => 50]);
        Product::updateOrCreate(['company_id' => $company->id, 'sku' => 'HOG-014'], ['category_id' => $home->id, 'name' => 'Set de tazas Nexo', 'unit_price' => 79000, 'cost_price' => 45000, 'stock' => 18, 'min_stock' => 25]);
        Product::updateOrCreate(['company_id' => $company->id, 'sku' => 'PAP-203'], ['name' => 'Cuaderno ejecutivo A5', 'unit_price' => 32000, 'cost_price' => 18000, 'stock' => 96, 'min_stock' => 30]);
        Customer::updateOrCreate(['company_id' => $company->id, 'identification' => '900123456-1'], ['type' => 'NIT', 'name' => 'Constructora Arca S.A.S.', 'email' => 'compras@arca.test', 'phone' => '3001234567']);
        Supplier::updateOrCreate(['company_id' => $company->id, 'tax_id' => '800111222-3'], ['name' => 'Distribuciones Andinas', 'email' => 'ventas@andinas.test', 'phone' => '6015550101']);
    }
}
