<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => ['en' => 'When is the best time to visit?', 'km' => 'តើពេលណាជាពេលវេលាល្អបំផុតសម្រាប់មកទស្សនា?'],
            'answer' => ['en' => 'The dry season from November to February is usually most comfortable.', 'km' => 'រដូវប្រាំងចាប់ពីខែវិច្ឆិកាដល់ខែកុម្ភៈ ជាពេលវេលាដែលមានអាកាសធាតុល្អ។'],
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
