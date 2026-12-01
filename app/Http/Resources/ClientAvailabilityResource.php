<?php

namespace App\Http\Resources;

use App\Http\Resources\Client\ClientResource;
use App\Models\ClientAvailability;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ClientAvailability */
class ClientAvailabilityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->when(!empty($this->id), fn() => $this->id),

            'client_id' => $this->when(!empty($this->client_id), fn() => $this->client_id),
            'day_of_week' => $this->when(!empty($this->day_of_week), fn() => $this->day_of_week),
            'day_name' => $this->when(!empty($this->day_name), fn() => $this->day_name),
            'booking_lead_weeks' => $this->when(!empty($this->booking_lead_weeks), fn() => $this->booking_lead_weeks),
            'start_time' => $this->when(!empty($this->start_time), fn() => $this->start_time?->format('H:i')),
            'end_time' => $this->when(!empty($this->end_time), fn() => $this->end_time?->format('H:i')),
            'created_at' => $this->when(!empty($this->created_at), fn() => $this->created_at?->toDateTimeString()),
            'updated_at' => $this->when(!empty($this->updated_at), fn() => $this->updated_at?->toDateTimeString()),
        ];
    }
}
