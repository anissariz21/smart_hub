<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CheckInResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'booking_id'     => $this->booking_id,
            'user'           => [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ],
            'checked_in_at'  => $this->checked_in_at->toISOString(),
            'checked_out_at' => $this->checked_out_at?->toISOString(),
            'status'         => $this->status,
            'notes'          => $this->notes,
            'created_at'     => $this->created_at->toISOString(),
        ];
    }
}