<?php

namespace App\Http\Resources;

use App\Http\Resources\User\UserResource;
use App\Models\UserMasterService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin UserMasterService */
class UserMasterServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'user_id'     => $this->user_id,
            'service_id'  => $this->service_id,
            'price_type'  => $this->price_type,
            'price_value' => (float) $this->price_value,
            'user'        => [
                'id'   => $this->whenLoaded('user', fn () => $this->user->id),
                'name' => $this->whenLoaded('user', fn () => $this->user->name),
            ],
            'service'     => new ServiceResource($this->whenLoaded('service')),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
