<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Dev;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dev>
 */
class DevFactory extends Factory
{
    
    protected $model = Dev::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'seniority' => $this->faker->randomElement(['jr', 'pl', 'sr']),
            'skills' => $this->faker->words(5, true),
        ];
    }
}
