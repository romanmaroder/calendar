<?php

namespace Database\Factories;

use App\Models\ServicePriceHistory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ServicePriceHistoryFactory extends Factory
{
    protected $model = ServicePriceHistory::class;

    public function definition(): array
    {
        return [
            'service_id' => $this->faker->word(),
            'price' => $this->faker->word(),
            'changed_at' => $this->faker->word(),
            'changed_by' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
