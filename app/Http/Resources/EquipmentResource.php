<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquipmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'code'          => $this->code,
            'description'   => $this->description,
            'status'        => $this->status,
            'quantity'      => $this->quantity,
            'available_qty' => $this->available_qty,
            'location'      => $this->location,
            'is_available'  => $this->isAvailable(),
            'created_at'    => $this->created_at->toISOString(),
        ];
    }
}