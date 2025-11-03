<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return[
            'title'=>$this->title,
            'notes'=>$this->notes,
            'notes'=>$this->notes,
            'user_id'=>$this->user_id,
            'id'=>$this->id

        ];

    }
}
