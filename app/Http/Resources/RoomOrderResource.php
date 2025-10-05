<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomOrderResource extends JsonResource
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
            'order_id' => $this->order->id,
            'room_id' => $this->room->id,
            'orderCountRooms' => $this->orderCountRooms,
            'dailyPrice' => $this->dailyPrice,
        ];
    }
}
