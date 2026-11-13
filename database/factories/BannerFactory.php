<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'headline' => ['en' => fake()->sentence(4), 'km' => 'ស្វែងយល់ពីធម្មជាតិ និងបេតិកភណ្ឌ'],
            'subtitle' => ['en' => fake()->sentence(), 'km' => 'ដំណើរកម្សាន្តប្រកបដោយការទទួលខុសត្រូវ។'],
            'image' => null,
            'video_url' => null,
            'cta_label' => ['en' => 'Explore', 'km' => 'ស្វែងយល់'],
            'cta_url' => '/destinations',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
