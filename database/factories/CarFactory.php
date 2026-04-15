<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\Cars\Models\Car;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        return [
            'name'                => $this->faker->word(),
            'brand'               => $this->faker->randomElement(['Toyota', 'Honda', 'Ford', 'BMW', 'Daihatsu', 'Porsche', 'Hyundai']),
            // 'price_per_day' => $this->faker->randomFloat(2, 20, 300),
            'price_per_day'       => $this->faker->numberBetween(100000, 1000000),
            'availability_status' => $this->faker->randomElement(['available', 'booked']),
        ];
    }
}
