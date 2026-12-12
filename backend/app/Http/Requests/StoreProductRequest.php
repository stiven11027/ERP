<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array { return ['name'=>['required','string','max:180'],'sku'=>['required','string','max:80'],'barcode'=>['nullable','string','max:80'],'category_id'=>['nullable','exists:categories,id'],'brand_id'=>['nullable','exists:brands,id'],'description'=>['nullable','string'],'unit_price'=>['required','numeric','min:0'],'cost_price'=>['required','numeric','min:0'],'stock'=>['integer','min:0'],'min_stock'=>['integer','min:0']]; }
}
