<?php

namespace App\Http\Resources;

use App\Models\ServicePriceSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ServicePriceSchedule */
class ServicePriceScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'service_id' => $this->service_id,
            'price' => $this->price,
            'discount_percent' => $this->discount_percent,
            'effective_from' => $this->effective_from,
            'applied' => $this->applied,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'service' => $this->service,

            'service' => new ServiceResource($this->whenLoaded('service')),
        ];
    }
}
