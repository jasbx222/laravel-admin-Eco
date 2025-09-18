<?php

namespace App\Http\Resources\SocialMedia;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SocialMediaLinkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 
            'platform' => $this->platform,
            'link' => $this->link,
            'icon' => getImageUrl($this->icon)
        ];
    }
}
