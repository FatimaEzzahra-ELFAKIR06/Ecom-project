<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
// use App\Http\Controllers\ApiProduct;


class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'description' => $this->description,
        'price' => $this->price,
        'type' => $this->type,
        'picture' => $this->picture,

       
        'category' => $this->category ? [
            'id' => $this->category->id,
            'name' => $this->category->name,
        ] : null,
    ];
}

    
}
