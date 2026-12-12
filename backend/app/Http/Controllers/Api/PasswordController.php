<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function forgot(Request $request)
    {
        $data = $request->validate(['email' => ['required','email']]);
        $status = Password::sendResetLink($data);
        return $status === Password::RESET_LINK_SENT ? response()->json(['message'=>'Si el correo existe, recibirás instrucciones.']) : response()->json(['message'=>'No fue posible procesar la solicitud.'], 422);
    }

    public function reset(Request $request)
    {
        $data = $request->validate(['token'=>['required','string'],'email'=>['required','email'],'password'=>['required','string','min:12','confirmed']]);
        $status = Password::reset($data, function ($user, $password) { $user->forceFill(['password'=>Hash::make($password),'remember_token'=>Str::random(60)])->save(); event(new PasswordReset($user)); });
        return $status === Password::PASSWORD_RESET ? response()->json(['message'=>'Contraseña actualizada.']) : response()->json(['message'=>'El enlace no es válido o expiró.'], 422);
    }
}
