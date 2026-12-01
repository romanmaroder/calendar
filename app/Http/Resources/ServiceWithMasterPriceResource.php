<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceWithMasterPriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this['id'],
            'name'              => $this['name'],
            'group_id'          => $this['group_id'],
            'group_name'        => $this['group_name'],
            'base_price'        => $this['base_price'],
            'has_custom_price'  => $this['has_custom_price'],
            'price_type'        => $this['price_type'],
            'price_value'       => $this['price_value'],
            'master_price'      => $this['master_price'],
            'description'       => $this['description'],
            'is_active'         => $this['is_active'],
            'master_service_id' => $this['master_service_id'],
        ];
    }
}
