<?php

namespace Database\Factories;

use App\Models\UserMasterService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class UserMasterServiceFactory extends Factory
{
    protected $model = UserMasterService::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->word(),
            'service_id' => $this->faker->word(),
            'price_type' => $this->faker->word(),
            'price_value' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
