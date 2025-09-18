<?php

namespace App\Http\Resources\Admin\coupons;

use App\Http\Resources\Admin\clients\ClientResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *  "id": 1,
   
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [


            'client'=>new ClientResource($this->client)


            
        ];
    }
}
