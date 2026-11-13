<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Trail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trail>
 */
class TrailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'destination_id' => Destination::factory(),
            'name' => ['en' => fake()->unique()->words(2, true).' Trail', 'km' => 'ផ្លូវដើរធម្មជាតិ'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'ផ្លូវដើរឆ្លងកាត់ទេសភាពធម្មជាតិ។'],
            'distance_km' => fake()->randomFloat(2, 1, 12),
            'duration_minutes' => fake()->numberBetween(30, 240),
            'elevation_m' => fake()->numberBetween(10, 500),
            'difficulty' => fake()->randomElement(['easy', 'moderate', 'challenging']),
            'map_pdf' => null,
            'map_gpx' => null,
            'cover_image' => null,
            'packing_list' => [
                ['km' => 'ទឹកផឹក', 'en' => 'Drinking water'],
                ['km' => 'ស្បែកជើងដើរ', 'en' => 'Walking shoes'],
            ],
            'status' => 'published',
            'is_published' => true,
        ];
    }
}
