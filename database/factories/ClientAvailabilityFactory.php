<?php

namespace Database\Factories;

use App\Models\ClientAvailability;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ClientAvailabilityFactory extends Factory
{
    protected $model = ClientAvailability::class;

    public function definition(): array
    {
        return [
            'client_id' => $this->faker->word(),
            'day_of_week' => $this->faker->word(),
            'booking_lead_weeks' => $this->faker->word(),
            'start_time' => $this->faker->word(),
            'end_time' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
