<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['en' => fake()->unique()->words(2, true), 'km' => 'ធម្មជាតិ'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'តំបន់ទេសចរណ៍ធម្មជាតិ'],
            'icon' => fake()->randomElement(['mountain', 'tree', 'waterfall', 'temple']),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
