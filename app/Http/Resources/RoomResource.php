<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ,
            'product_id' => $this->product_id,
            'product' => $this->product->name_uz,
            'type' => $this->type,
            'rooms_count' => $this->rooms_count,
            'how_many_people' => $this->how_many_people,
            'one_person_price' => $this->one_person_price,
            'created_at' => $this->created_at,
            'images' => RoomImageResource::collection($this->roomImages) ,
        ];
    }
}
