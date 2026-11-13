<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['en' => 'Community Nature Walk', 'km' => 'ដំណើរដើរលេងជាមួយសហគមន៍'],
            'slug' => fake()->unique()->slug(),
            'description' => ['en' => fake()->sentence(), 'km' => 'សកម្មភាពសហគមន៍ដើម្បីថែរក្សាបរិស្ថាន។'],
            'venue' => 'Prei Community Center',
            'starts_at' => now()->addMonth(),
            'ends_at' => now()->addMonth()->addHours(3),
            'image' => null,
            'is_published' => true,
        ];
    }
}
