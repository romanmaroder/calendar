<?php

namespace Database\Factories;

use App\Models\ServiceGroup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ServiceGroupFactory extends Factory
{
    protected $model = ServiceGroup::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'sort_order' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
