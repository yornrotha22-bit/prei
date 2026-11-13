<?php

namespace Database\Factories;

use App\Models\Accommodation;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Accommodation>
 */
class AccommodationFactory extends Factory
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
            'name' => ['en' => fake()->unique()->company().' Guesthouse', 'km' => 'ផ្ទះសំណាក់សហគមន៍'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'កន្លែងស្នាក់នៅប្រកបដោយផាសុកភាព។'],
            'type' => 'guesthouse',
            'phone' => fake()->phoneNumber(),
            'website' => null,
            'price_from' => fake()->numberBetween(10, 80),
            'price_to' => fake()->numberBetween(80, 150),
            'telegram' => '@prei_stay',
            'facebook' => 'https://facebook.com/prei.stay',
            'latitude' => fake()->latitude(10, 14),
            'longitude' => fake()->longitude(102, 106),
            'image' => null,
            'images' => [],
            'is_active' => true,
            'is_published' => true,
        ];
    }
}
