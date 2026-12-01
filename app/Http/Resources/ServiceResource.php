<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Service */
class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'group_id'    => $this->group_id,
            'group'       => new ServiceGroupResource($this->whenLoaded('group')),
            'name'        => $this->name,
            'price'       => (float) $this->price,
            'sort_order'  => $this->sort_order,
            'description' => $this->description,
            'is_active'   => $this->is_active,
            'price_history' => ServicePriceHistoryResource::collection(
                $this->whenLoaded('priceHistories')
            ),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
