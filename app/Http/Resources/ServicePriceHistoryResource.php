<?php

namespace App\Http\Resources;

use App\Models\ServicePriceHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ServicePriceHistory */
class ServicePriceHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'service_id' => $this->service_id,
            'price'      => (float) $this->price,
            'changed_at' => $this->changed_at?->toIso8601String(),
            'changed_by' => $this->changed_by,
        ];
    }
}
