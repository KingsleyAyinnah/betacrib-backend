<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InspectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lease_id' => $this->lease_id,
            'property_title' => $this->property->title,
            'property_address' => $this->property->address,
            'tenant_name' => $this->tenant->full_name,
            'agent_name' => $this->agent->full_name,
            'scheduled_at' => $this->scheduled_at->toIso8601String(),
            'checkin_lat' => $this->checkin_lat,
            'checkin_lng' => $this->checkin_lng,
            'status' => $this->status,
            'proof_media_path' => $this->proof_media_path,
            'pin_verified_at' => $this->pin_verified_at ? $this->pin_verified_at->toIso8601String() : null,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
