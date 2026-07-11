<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property' => new PropertyResource($this->whenLoaded('property') ?? $this->property),
            'tenant' => new UserResource($this->whenLoaded('tenant') ?? $this->tenant),
            'landlord' => new UserResource($this->whenLoaded('landlord') ?? $this->landlord),
            'agent' => $this->agent ? new UserResource($this->agent) : null,
            'start_date' => $this->start_date->toDateString(),
            'end_date' => $this->end_date->toDateString(),
            'rent_amount' => (float) $this->rent_amount,
            'caution_deposit' => (float) $this->caution_deposit,
            'service_charge' => (float) $this->service_charge,
            'status' => $this->status,
            'escrow_status' => $this->escrow ? $this->escrow->status : 'none',
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
