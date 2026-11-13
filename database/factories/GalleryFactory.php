<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['en' => 'Mountain scenery', 'km' => 'ទេសភាពភ្នំ'],
            'image_path' => 'gallery/sample.webp',
            'alt_text' => ['en' => 'Green mountains in Cambodia', 'km' => 'ភ្នំពណ៌បៃតងនៅកម្ពុជា'],
            'category' => 'mountain',
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
