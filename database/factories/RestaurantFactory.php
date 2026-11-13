<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Restaurant>
 */
class RestaurantFactory extends Factory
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
            'name' => ['en' => fake()->unique()->company().' Kitchen', 'km' => 'ហាងម្ហូបក្នុងតំបន់'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'បម្រើម្ហូបខ្មែរបែបប្រពៃណី។'],
            'cuisine' => ['en' => 'Khmer', 'km' => 'ម្ហូបខ្មែរ'],
            'phone' => fake()->phoneNumber(),
            'telegram' => '@prei_kitchen',
            'facebook' => 'https://facebook.com/prei.kitchen',
            'opening_hours' => '08:00–20:00',
            'price_from' => 3,
            'price_to' => 15,
            'latitude' => fake()->latitude(10, 14),
            'longitude' => fake()->longitude(102, 106),
            'image' => null,
            'images' => [],
            'is_active' => true,
            'is_published' => true,
        ];
    }
}
