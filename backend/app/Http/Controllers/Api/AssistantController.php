<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\BusinessAssistant;
use Illuminate\Http\Request;
class AssistantController extends Controller
{
    public function __invoke(Request $request, BusinessAssistant $assistant){$data=$request->validate(['question'=>['required','string','max:500']]);return response()->json(['data'=>$assistant->answer((int)$request->attributes->get('company_id'),$data['question'])]);}
}
