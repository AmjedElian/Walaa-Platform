<?php

namespace Database\Factories;

use App\Models\Reward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reward>
 */
class RewardFactory extends Factory
{
    protected $model = Reward::class;

    public function definition(): array
    {
        return [
            'name'   => ucfirst(fake()->words(2, true)),
            'cost'   => fake()->numberBetween(5, 50),
            'stock'  => fake()->optional(0.75)->numberBetween(0, 50),
            'active' => fake()->boolean(85),
            'icon'   => fake()->randomElement(['coffee', 'cup-soda', 'cookie', 'cake', 'gift']),
            'color'  => fake()->randomElement(['latte', 'honey', 'rose', 'matcha']),
        ];
    }
}
