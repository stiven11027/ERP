<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array { return ['name'=>['sometimes','string','max:180'],'barcode'=>['nullable','string','max:80'],'description'=>['nullable','string'],'unit_price'=>['sometimes','numeric','min:0'],'cost_price'=>['sometimes','numeric','min:0'],'min_stock'=>['sometimes','integer','min:0'],'active'=>['sometimes','boolean']]; }
}
