<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    public function definition(): array
    {
        $brands = ['Toyota', 'Hyundai', 'Kia', 'BMW', 'Volkswagen', 'Lada'];
        $models = ['Camry', 'Tucson', 'Rio', 'X5', 'Polo', 'Vesta'];

        return [
            'brand' => fake()->randomElement($brands),
            'model' => fake()->randomElement($models),
            'manufacture_year' => fake()->numberBetween(2012, 2025),
            'vin' => strtoupper(fake()->bothify('?????????????????')),
            'registration_number' => strtoupper(fake()->bothify('?###??')),
            'daily_price' => fake()->numberBetween(1500, 9500),
            'status' => fake()->randomElement(['available', 'rented', 'service']),
        ];
    }
}
