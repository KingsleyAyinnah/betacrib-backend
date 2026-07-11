<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'landlord_id' => $this->landlord_id,
            'agent_id' => $this->agent_id,
            'title' => $this->title,
            'description' => $this->description,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'geo_lat' => $this->geo_lat,
            'geo_lng' => $this->geo_lng,
            'rent_amount' => (float) $this->rent_amount,
            'caution_deposit' => (float) $this->caution_deposit,
            'agent_fee_percent' => (float) $this->agent_fee_percent,
            'property_type' => $this->property_type,
            'status' => $this->status,
            'verified_score' => $this->verified_score,
            'media' => $this->media->map(fn($item) => [
                'id' => $item->id,
                'type' => $item->type,
                'file_path' => $item->file_path,
                'thumbnail_path' => $item->thumbnail_path,
                'is_primary' => $item->is_primary,
            ]),
            'reviews_count' => $this->reviews->count(),
            'rating_average' => $this->reviews->avg('rating_overall') ?? 0.0,
            'rating_light' => $this->reviews->avg('rating_light') ?? 0.0,
            'rating_water' => $this->reviews->avg('rating_water') ?? 0.0,
            'rating_security' => $this->reviews->avg('rating_security') ?? 0.0,
            'rating_maintenance' => $this->reviews->avg('rating_maintenance') ?? 0.0,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
