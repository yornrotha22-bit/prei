<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\DestinationImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DestinationImage>
 */
class DestinationImageFactory extends Factory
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
            'path' => 'destinations/sample.webp',
            'alt_text' => ['en' => 'Cambodian landscape', 'km' => 'ទេសភាពធម្មជាតិកម្ពុជា'],
            'sort_order' => 0,
            'is_cover' => false,
        ];
    }
}
