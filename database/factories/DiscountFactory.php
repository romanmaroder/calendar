<?php

namespace Database\Factories;

use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class DiscountFactory extends Factory
{
    protected $model = Discount::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'type' => $this->faker->word(),
            'value' => $this->faker->word(),
            'service_id' => $this->faker->word(),
            'group_id' => $this->faker->word(),
            'user_id' => $this->faker->word(),
            'starts_at' => $this->faker->word(),
            'ends_at' => $this->faker->word(),
            'min_price' => $this->faker->word(),
            'max_discount_amount' => $this->faker->word(),
            'is_stackable' => $this->faker->word(),
            'is_active' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
