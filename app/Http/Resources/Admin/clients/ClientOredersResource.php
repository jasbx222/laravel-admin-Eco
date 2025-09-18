<?php

namespace App\Http\Resources\Admin\clients;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientOredersResource extends JsonResource
{
    protected function date_format($date)
{
    return \Carbon\Carbon::parse($date)->format('Y-m-d H:i');
}
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id'=>$this->client->id,
            'client' => $this->client->name,
            'status' => $this->status,
            'coupon_id' => $this->coupon_id ? $this->coupon_id : 'no coupon',
            'discount' => $this->discount,
            'delivery_price' => $this->delivery_price,
            'total' => $this->total,
            'date'=>$this->date_format($this->created_at)
            

        ];
    }
}
