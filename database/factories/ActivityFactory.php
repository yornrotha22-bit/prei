<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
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
            'name' => ['en' => fake()->randomElement(['Hiking', 'Swimming', 'Temple visit']), 'km' => 'ដើរលេងធម្មជាតិ'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'សកម្មភាពសម្រាប់ភ្ញៀវទេសចរ។'],
            'duration' => '2 hours',
            'difficulty' => 'easy',
            'icon' => 'footprints',
            'price_from' => 5,
            'price_to' => 20,
            'phone' => fake()->phoneNumber(),
            'telegram' => '@prei_guides',
            'facebook' => 'https://facebook.com/prei.guides',
            'latitude' => fake()->latitude(10, 14),
            'longitude' => fake()->longitude(102, 106),
            'image' => null,
            'images' => [],
            'is_active' => true,
            'is_published' => true,
        ];
    }
}
