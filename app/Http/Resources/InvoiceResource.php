<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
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
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'order_id' => $this->order->id,
            'product_id' => $this->product->id,
            'product_name' => $this->product->name_uz,
            'transaction_id' => $this->trans_id,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
            'organization_fee' => $this->organization_fee,
            'service_charge' => $this->service_charge,
        ];
    }
}
