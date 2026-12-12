<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\TotpService;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required','string','max:120'], 'email' => ['required','email','max:160','unique:users,email'], 'password' => ['required','string','min:12','confirmed'], 'company_name' => ['required','string','max:160']]);
        $result = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
            $company = Company::create(['name' => $data['company_name'], 'legal_name' => $data['company_name']]);
            $user->companies()->attach($company, ['is_owner' => true]);
            $permissionSlugs = ['dashboard.view','products.view','products.manage','customers.manage','suppliers.manage','sales.manage','finance.view','reports.view','users.manage','audit.view'];
            foreach ($permissionSlugs as $slug) Permission::firstOrCreate(['slug' => $slug], ['name' => ucwords(str_replace(['.', '-'], ' ', $slug))]);
            $role = Role::firstOrCreate(['company_id' => $company->id, 'slug' => 'administrador'], ['name' => 'Administrador empresarial']);
            $role->permissions()->sync(Permission::all()->pluck('id'));
            $user->roles()->attach($role, ['company_id' => $company->id]);
            return compact('user', 'company');
        });
        return response()->json(['user' => $result['user'], 'company' => $result['company'], 'token' => $result['user']->createToken('web')->plainTextToken], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required','email'], 'password' => ['required','string']]);
        $user = User::where('email', $data['email'])->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 422, 'Las credenciales no son válidas.');
        $company = $user->companies()->first();
        if ($user->two_factor_confirmed_at) return response()->json(['two_factor_required' => true, 'challenge' => encrypt(['user_id' => $user->id, 'expires_at' => now()->addMinutes(5)->timestamp])]);
        return response()->json(['user' => $user, 'company' => $company, 'companies' => $user->companies, 'token' => $user->createToken('web')->plainTextToken]);
    }

    public function twoFactorSetup(Request $request, TotpService $totp): JsonResponse
    {
        $user = $request->user(); $secret = $user->two_factor_secret ?: $totp->generateSecret(); $user->forceFill(['two_factor_secret' => encrypt($secret)])->save();
        return response()->json(['secret' => $secret, 'otpauth_uri' => $totp->provisioningUri($secret, $user->email)]);
    }

    public function twoFactorConfirm(Request $request, TotpService $totp): JsonResponse
    {
        $data = $request->validate(['code' => ['required','digits:6']]); $user = $request->user(); abort_unless($user->two_factor_secret && $totp->verify(decrypt($user->two_factor_secret), $data['code']), 422, 'El código 2FA no es válido.'); $user->forceFill(['two_factor_confirmed_at' => now()])->save(); return response()->json(['message' => '2FA activado.']);
    }

    public function twoFactorVerify(Request $request, TotpService $totp): JsonResponse
    {
        $data = $request->validate(['challenge' => ['required','string'], 'code' => ['required','digits:6']]); $payload = decrypt($data['challenge']); abort_if(now()->timestamp > $payload['expires_at'], 422, 'El desafío 2FA expiró.'); $user = User::findOrFail($payload['user_id']); abort_unless($user->two_factor_secret && $totp->verify(decrypt($user->two_factor_secret), $data['code']), 422, 'El código 2FA no es válido.'); $company = $user->companies()->first(); return response()->json(['user'=>$user,'company'=>$company,'companies'=>$user->companies,'token'=>$user->createToken('web')->plainTextToken]);
    }

    public function twoFactorDisable(Request $request): JsonResponse { $data=$request->validate(['password'=>['required','string']]); abort_unless(Hash::check($data['password'],$request->user()->password),422,'La contraseña no es válida.'); $request->user()->forceFill(['two_factor_secret'=>null,'two_factor_confirmed_at'=>null])->save(); return response()->json(['message'=>'2FA desactivado.']); }

    public function me(Request $request): JsonResponse { return response()->json(['user' => $request->user()->load('companies')]); }
    public function logout(Request $request): JsonResponse { $request->user()->currentAccessToken()?->delete(); return response()->json(['message' => 'Sesión cerrada.']); }
    public function sendVerification(Request $request): JsonResponse { if ($request->user()->hasVerifiedEmail()) return response()->json(['message'=>'El correo ya está verificado.']); $request->user()->sendEmailVerificationNotification(); return response()->json(['message'=>'Correo de verificación enviado.']); }
    public function verifyEmail(EmailVerificationRequest $request): JsonResponse { if (! $request->user()->hasVerifiedEmail()) $request->user()->markEmailAsVerified(); return response()->json(['message'=>'Correo verificado.']); }
}
