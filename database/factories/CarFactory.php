<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        $isRegistered = $this->faker->boolean;
        return [
            'name' => $this->faker->company . ' ' . $this->faker->word,
            'is_registered' => $isRegistered,
            'registration_number' => $isRegistered
                ? $this->faker->bothify('??-###')
                : null,
        ];
    }
}