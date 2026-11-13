<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => ['en' => fake()->words(3, true), 'km' => 'ព័ត៌មានគេហទំព័រ'],
            'content' => ['en' => fake()->paragraphs(3, true), 'km' => 'ខ្លឹមសារគំរូសម្រាប់ទំព័រគេហទំព័រ។'],
            'meta_title' => null,
            'meta_description' => null,
            'status' => 'published',
            'is_published' => true,
            'published_at' => now(),
            'sort_order' => 0,
        ];
    }
}
