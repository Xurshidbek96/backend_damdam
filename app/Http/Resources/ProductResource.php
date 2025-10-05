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
        return [
            'id' => $this->id ,
            'category_id' => $this->category->id ,
            'category_uz' => $this->category->name_uz,
            'category_ru' => $this->category->name_ru,
            'category_en' => $this->category->name_en,
            'owner_id' => $this->owner->id,
            'owner' => $this->owner->name,
            'user_id' => $this->user->id,
            'user' => $this->user->name,
            'phone' => $this->owner->phone,
            'region_id' => $this->region->id ,
            'region' => $this->region->name ,
            'district_id' => $this->district->id ,
            'district' => $this->district->name ,
            'address' => $this->address,
            'type_with_who' => $this->type_with_who ,
            'location_latitude' => $this->location_latitude ,
            'location_longitude' => $this->location_longitude ,
            'name_uz' => $this->name_uz,
            'name_ru' => $this->name_ru,
            'name_en' => $this->name_en,
            'description_uz' => $this->description_uz,
            'description_ru' => $this->description_ru,
            'description_en' => $this->description_en,
            'views' => $this->views,
            'statusTop' => $this->statusTop,

            'c_number_rooms' => $this->c_number_rooms,
            'c_number_floors' => $this->c_number_floors,
            'c_number_beds' => $this->c_number_beds,
            'c_number_people' => $this->c_number_people,
            'c_number_bathroom' => $this->c_number_bathroom,
            'c_number_pool' => $this->c_number_pool,
            'c_price' => $this->c_price,
            'c_weekend_price' => $this->c_weekend_price,

            'rooms' => RoomResource::collection($this->rooms) ,
            'images' => ImageResource::collection($this->images) ,
            'offers' => $this->offers->toArray(),
            'services' => $this->services->toArray(),
            'conditions' => $this->conditions->toArray(),
            'days' => DayResource::collection($this->days) ,
            'created_at' => $this->created_at ,
            'updated_at' => $this->updated_at ,
            'orders' => OrderResource::collection($this->orders) ,
            //
        ];
    }
}
