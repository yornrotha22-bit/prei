<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['en' => fake()->sentence(5), 'km' => 'រឿងរ៉ាវពីធម្មជាតិ និងបេតិកភណ្ឌ'],
            'slug' => fake()->unique()->slug(),
            'excerpt' => ['en' => fake()->sentence(), 'km' => 'ស្វែងយល់អំពីប្រវត្តិសាស្ត្រ និងទេសភាពក្នុងតំបន់។'],
            'body' => ['en' => fake()->paragraphs(3, true), 'km' => 'អត្ថបទណែនាំអំពីការធ្វើដំណើរប្រកបដោយការទទួលខុសត្រូវ។'],
            'cover_image' => null,
            'published_at' => now(),
        ];
    }
}
