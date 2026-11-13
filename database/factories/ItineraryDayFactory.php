<?php

namespace Database\Factories;

use App\Models\Itinerary;
use App\Models\ItineraryDay;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItineraryDay>
 */
class ItineraryDayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'itinerary_id' => Itinerary::factory(),
            'destination_id' => null,
            'day_number' => 1,
            'time' => '08:00',
            'title' => ['en' => 'Explore the region', 'km' => 'ស្វែងយល់ពីតំបន់'],
            'description' => ['en' => fake()->paragraph(), 'km' => 'ចាប់ផ្តើមដំណើរទស្សនកិច្ចនៅពេលព្រឹក។'],
            'icon' => 'sun',
            'activities' => ['en' => ['Scenic walk', 'Local lunch'], 'km' => ['ដើរទស្សនាទេសភាព', 'ទទួលទានអាហារថ្ងៃត្រង់']],
        ];
    }
}
