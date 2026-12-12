<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id'=>$this->id,'name'=>$this->name,'sku'=>$this->sku,'barcode'=>$this->barcode,'category'=>$this->whenLoaded('category', fn () => $this->category?->name),'brand'=>$this->whenLoaded('brand', fn () => $this->brand?->name),'unit_price'=>(float)$this->unit_price,'cost_price'=>(float)$this->cost_price,'stock'=>$this->stock,'min_stock'=>$this->min_stock,'low_stock'=>$this->stock <= $this->min_stock,'active'=>(bool)$this->active,'created_at'=>$this->created_at];
    }
}
