<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'product_id' => $this->product->id ,
            'product_uz' => $this->product->name_uz,
            'product_ru' => $this->product->name_ru,
            'product_en' => $this->product->name_en,
            'user_id' => $this->user_id,
            'user_name' => $this->user->name,
            'full_price' => $this->full_price ,
            'status' => $this->status,
            'arrival_time' =>$this->arrival_time,
            'time_to_leave' =>$this->time_to_leave,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'days' => DayResource::collection($this->days) ,
            'invoice' => new InvoiceResource($this->invoice),
        ];
    }
}
