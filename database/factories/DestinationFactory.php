<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['en' => fake()->unique()->words(3, true), 'km' => 'ទឹកជ្រោះធម្មជាតិ'],
            'slug' => fake()->unique()->slug(),
            'summary' => ['en' => fake()->sentence(), 'km' => 'កន្លែងសម្រាកលំហែកាយដ៏ស្រស់ស្អាត។'],
            'description' => ['en' => fake()->paragraph(), 'km' => 'សូមរីករាយជាមួយទេសភាពធម្មជាតិ និងបរិស្ថានស្អាត។'],
            'history' => ['en' => fake()->paragraph(), 'km' => 'តំបន់នេះមានប្រវត្តិសាស្ត្រយូរអង្វែង។'],
            'how_to_get_there' => ['en' => 'Follow the local road signs from the town center.', 'km' => 'ធ្វើដំណើរតាមផ្លូវក្នុងតំបន់ពីកណ្តាលក្រុង។'],
            'rules' => ['en' => 'Take your rubbish with you and respect local communities.', 'km' => 'សូមយកសំរាមត្រឡប់ទៅវិញ និងគោរពសហគមន៍មូលដ្ឋាន។'],
            'cover_image' => null,
            'latitude' => fake()->latitude(10, 14),
            'longitude' => fake()->longitude(102, 106),
            'opening_hours' => '07:00–17:00',
            'entrance_fee' => 2,
            'best_season' => 'November–February',
            'difficulty' => 'easy',
            'is_featured' => false,
            'status' => 'published',
            'is_published' => true,
            'published_at' => now(),
            'best_months' => [11, 12, 1, 2],
            'views' => 0,
        ];
    }
}
