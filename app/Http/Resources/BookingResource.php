<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'user'         => ['id' => $this->user->id, 'name' => $this->user->name],
            'equipment'    => new EquipmentResource($this->whenLoaded('equipment')),
            'start_time'   => $this->start_time->toISOString(),
            'end_time'     => $this->end_time->toISOString(),
            'status'       => $this->status,
            'notes'        => $this->notes,
            'check_in'     => new CheckInResource($this->whenLoaded('checkIn')),
            'created_at'   => $this->created_at->toISOString(),
        ];
    }
}