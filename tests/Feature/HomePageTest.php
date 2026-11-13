<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::flushCache();
    }

    public function test_home_page_lists_published_destinations_only(): void
    {
        $category = Category::factory()->create();

        Destination::factory()->create([
            'category_id' => $category->id,
            'name' => ['km' => 'គោលដៅសាធារណៈ', 'en' => 'Public Spot'],
        ]);

        Destination::factory()->create([
            'name' => ['km' => 'គោលដៅព្រាង', 'en' => 'Draft Spot'],
            'status' => 'draft',
            'is_published' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('គោលដៅសាធារណៈ')
            ->assertDontSee('គោលដៅព្រាង');
    }

    public function test_home_page_uses_the_site_name_and_contact_details_from_settings(): void
    {
        Setting::set('site_name', ['km' => 'ព្រៃសាកល្បង', 'en' => 'Test Forest'], 'general');
        Setting::set('contact_email', 'info@example.test', 'contact');

        $this->get('/')
            ->assertOk()
            ->assertSee('ព្រៃសាកល្បង')
            ->assertSee('info@example.test');
    }

    public function test_home_page_uses_the_active_banner_headline(): void
    {
        Banner::factory()->create([
            'headline' => ['km' => 'ចំណងជើងបដា', 'en' => 'Banner headline'],
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('ចំណងជើងបដា');
    }

    public function test_home_page_filters_destinations_by_category_slug(): void
    {
        $mountains = Category::factory()->create(['slug' => 'mountains']);
        $forests = Category::factory()->create(['slug' => 'forests']);

        Destination::factory()->create([
            'category_id' => $mountains->id,
            'name' => ['km' => 'ភ្នំសាកល្បង', 'en' => 'Mountain Spot'],
        ]);

        Destination::factory()->create([
            'category_id' => $forests->id,
            'name' => ['km' => 'ព្រៃសាកល្បង', 'en' => 'Forest Spot'],
        ]);

        $this->get('/?category=mountains')
            ->assertOk()
            ->assertSee('ភ្នំសាកល្បង')
            ->assertDontSee('ព្រៃសាកល្បង');
    }

    public function test_language_switch_renders_english_content_and_persists_locale(): void
    {
        Destination::factory()->create([
            'name' => ['km' => 'គោលដៅខ្មែរ', 'en' => 'English Destination'],
        ]);

        $this->get('/?lang=en')
            ->assertOk()
            ->assertSee('English Destination')
            ->assertSee('Explore by mood')
            ->assertSessionHas('locale', 'en');

        $this->get('/')
            ->assertOk()
            ->assertSee('Explore by mood');
    }

    public function test_unsupported_locale_falls_back_to_the_default_language(): void
    {
        $this->get('/?lang=fr')
            ->assertOk()
            ->assertSessionMissing('locale')
            ->assertSee('ស្វែងរកតាមអារម្មណ៍');
    }
}
