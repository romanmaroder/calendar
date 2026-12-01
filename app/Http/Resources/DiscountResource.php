<?php

namespace App\Http\Resources;

use App\Http\Resources\User\UserResource;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Discount */
class DiscountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'name'                => $this->name,
            'type'                => $this->type,
            'value'               => (float) $this->value,
            'service_id'          => $this->service_id,
            'group_id'            => $this->group_id,
            'user_id'             => $this->user_id,
            'starts_at'           => $this->starts_at?->toIso8601String(),
            'ends_at'             => $this->ends_at?->toIso8601String(),
            'min_price'           => $this->min_price !== null ? (float) $this->min_price : null,
            'max_discount_amount' => $this->max_discount_amount !== null ? (float) $this->max_discount_amount : null,
            'is_stackable'        => $this->is_stackable,
            'is_active'            => $this->is_active,
            'created_at'           => $this->created_at?->toIso8601String(),
            'updated_at'           => $this->updated_at?->toIso8601String(),
        ];
    }
}
