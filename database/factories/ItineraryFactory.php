<?php

namespace Database\Factories;

use App\Models\Itinerary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Itinerary>
 */
class ItineraryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $days = fake()->randomElement([1, 2, 3]);

        return [
            'title' => ['en' => fake()->randomElement(['A Day in Nature', 'Weekend Escape']), 'km' => 'ដំណើរកម្សាន្តក្នុងធម្មជាតិ'],
            'slug' => fake()->unique()->slug(),
            'summary' => ['en' => fake()->sentence(), 'km' => 'ស្វែងយល់ពីទេសភាព និងបេតិកភណ្ឌក្នុងតំបន់។'],
            'type' => [1 => '1_day', 2 => '2d1n', 3 => '3d2n'][$days],
            'duration_days' => $days,
            'image' => null,
            'is_published' => true,
        ];
    }
}
