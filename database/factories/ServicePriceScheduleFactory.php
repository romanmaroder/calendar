<?php

namespace Database\Factories;

use App\Models\ServicePriceSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ServicePriceScheduleFactory extends Factory
{
    protected $model = ServicePriceSchedule::class;

    public function definition(): array
    {
        return [
            'service_id' => $this->faker->word(),
            'price' => $this->faker->randomFloat(),
            'discount_percent' => $this->faker->randomFloat(),
            'effective_from' => Carbon::now(),
            'applied' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
