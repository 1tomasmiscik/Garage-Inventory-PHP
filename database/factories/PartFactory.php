<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word . ' Part',
            'serialnumber' => $this->faker->unique()->bothify('SN-####'),
            'car_id' => Car::factory(),
        ];
    }
}
