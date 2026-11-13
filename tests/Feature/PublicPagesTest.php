<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Itinerary;
use App\Models\Page;
use App\Models\Post;
use App\Models\Trail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_destination_listing_page_shows_published_destinations(): void
    {
        $category = Category::factory()->create(['slug' => 'mountains']);

        Destination::factory()->create([
            'category_id' => $category->id,
            'name' => ['km' => 'គោលដៅផ្សាយ', 'en' => 'Published Spot'],
        ]);

        Destination::factory()->create([
            'name' => ['km' => 'គោលដៅព្រាង', 'en' => 'Draft Spot'],
            'status' => 'draft',
            'is_published' => false,
        ]);

        $this->get('/destinations')
            ->assertOk()
            ->assertSee('គោលដៅផ្សាយ')
            ->assertDontSee('គោលដៅព្រាង');
    }

    public function test_destination_listing_can_be_filtered_by_category(): void
    {
        $mountains = Category::factory()->create(['slug' => 'mountains']);
        $forests = Category::factory()->create(['slug' => 'forests']);

        Destination::factory()->create(['category_id' => $mountains->id, 'name' => ['km' => 'ភ្នំមួយ', 'en' => 'Mountain']]);
        Destination::factory()->create(['category_id' => $forests->id, 'name' => ['km' => 'ព្រៃមួយ', 'en' => 'Forest']]);

        $this->get('/destinations?category=mountains')
            ->assertOk()
            ->assertSee('ភ្នំមួយ')
            ->assertDontSee('ព្រៃមួយ');
    }

    public function test_destination_detail_increments_views_and_renders_content(): void
    {
        $destination = Destination::factory()->create([
            'name' => ['km' => 'ទឹកជ្រោះសាកល្បង', 'en' => 'Test Waterfall'],
            'description' => ['km' => '<p>ខ្លឹមសារសាកល្បង</p>', 'en' => '<p>Sample content</p>'],
            'views' => 5,
        ]);

        $this->get("/destinations/{$destination->slug}")
            ->assertOk()
            ->assertSee('ទឹកជ្រោះសាកល្បង')
            ->assertSee('ខ្លឹមសារសាកល្បង');

        $this->assertSame(6, $destination->fresh()->views);
    }

    public function test_destination_detail_shows_the_best_months_strip(): void
    {
        $destination = Destination::factory()->create([
            'best_months' => [11, 12, 1, 2],
        ]);

        $this->get("/destinations/{$destination->slug}")
            ->assertOk()
            ->assertSee(__('site.destinations_page.best_months_title'))
            ->assertSee(__('site.destinations_page.best_months_hint'))
            ->assertSee('season-month best', false);

        $response = $this->get("/destinations/{$destination->slug}");
        $bestMonths = substr_count($response->getContent(), 'season-month best');

        $this->assertSame(4, $bestMonths);
    }

    public function test_destination_detail_uses_the_location_link_from_admin(): void
    {
        $destination = Destination::factory()->create([
            'latitude' => 12.12,
            'longitude' => 104.12,
            'location_url' => 'https://www.google.com/maps/search/?api=1&query=12.12%2C104.12&data='.str_repeat('map-detail-', 30),
        ]);

        $this->get("/destinations/{$destination->slug}")
            ->assertOk()
            ->assertSee('https://www.google.com/maps/search/', false)
            ->assertDontSee('openstreetmap.org');
    }

    public function test_draft_destination_detail_returns_404(): void
    {
        $destination = Destination::factory()->create([
            'status' => 'draft',
            'is_published' => false,
        ]);

        $this->get("/destinations/{$destination->slug}")->assertNotFound();
    }

    public function test_experiences_page_lists_trails_and_stays(): void
    {
        $destination = Destination::factory()->create(['name' => ['km' => 'គោលដៅមួយ', 'en' => 'Spot']]);

        Trail::factory()->create([
            'destination_id' => $destination->id,
            'name' => ['km' => 'ផ្លូវដើរសាកល្បង', 'en' => 'Test Trail'],
            'is_published' => true,
        ]);

        $this->get('/experiences')
            ->assertOk()
            ->assertSee('ផ្លូវដើរសាកល្បង');
    }

    public function test_posts_events_faqs_gallery_and_pages_render(): void
    {
        Post::factory()->create([
            'title' => ['km' => 'អត្ថបទសាកល្បង', 'en' => 'Test Post'],
            'slug' => 'test-post',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Event::factory()->create([
            'title' => ['km' => 'ព្រឹត្តិការណ៍សាកល្បង', 'en' => 'Test Event'],
            'starts_at' => now()->addDays(5),
            'is_published' => true,
        ]);

        Faq::factory()->create([
            'question' => ['km' => 'សំណួរសាកល្បង', 'en' => 'Test question'],
            'answer' => ['km' => 'ចម្លើយ', 'en' => 'Answer'],
            'is_active' => true,
        ]);

        Gallery::factory()->create([
            'title' => ['km' => 'រូបភាពសាកល្បង', 'en' => 'Test image'],
            'image_path' => 'gallery/sample.webp',
            'is_active' => true,
        ]);

        Page::factory()->create([
            'slug' => 'test-page',
            'title' => ['km' => 'ទំព័រសាកល្បង', 'en' => 'Test page'],
            'content' => ['km' => '<p>ខ្លឹមសារទំព័រ</p>', 'en' => '<p>Page content</p>'],
            'is_published' => true,
        ]);

        $this->get('/posts')->assertOk()->assertSee('អត្ថបទសាកល្បង');
        $this->get('/posts/test-post')->assertOk()->assertSee('អត្ថបទសាកល្បង');
        $this->get('/events')->assertOk()->assertSee('ព្រឹត្តិការណ៍សាកល្បង');
        $this->get('/faqs')->assertOk()->assertSee('សំណួរសាកល្បង');
        $this->get('/gallery')->assertOk()->assertSee('រូបភាពសាកល្បង');
        $this->get('/pages/test-page')->assertOk()->assertSee('ខ្លឹមសារទំព័រ');
    }

    public function test_itineraries_index_and_detail_render(): void
    {
        $itinerary = Itinerary::factory()->create([
            'title' => ['km' => 'កម្មវិធីសាកល្បង', 'en' => 'Test Itinerary'],
            'slug' => 'test-itinerary',
            'is_published' => true,
            'duration_days' => 1,
            'type' => '1_day',
        ]);

        $this->get('/itineraries')->assertOk()->assertSee('កម្មវិធីសាកល្បង');
        $this->get('/itineraries/test-itinerary')->assertOk()->assertSee('កម្មវិធីសាកល្បង');
    }

    public function test_contact_form_stores_a_message_and_shows_success(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Sokha',
            'email' => 'sokha@example.com',
            'phone' => '+855 12 000 000',
            'subject' => 'Hello',
            'message' => 'I would like to plan a trip to Prei next month.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'sokha@example.com',
            'subject' => 'Hello',
        ]);
    }

    public function test_contact_form_notifies_the_configured_telegram_chat(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '-1001234567890',
        ]);
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->post('/contact', [
            'name' => 'Sokha',
            'email' => 'sokha@example.com',
            'phone' => '+855 12 000 000',
            'subject' => 'Hello',
            'message' => 'I would like to plan a trip to Prei next month.',
        ])->assertRedirect('/contact')
            ->assertSessionHas('contact_success');

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.telegram.org/bottest-bot-token/sendMessage'
            && $request['chat_id'] === '-1001234567890'
            && str_contains($request['text'], 'sokha@example.com')
            && str_contains($request['text'], 'I would like to plan a trip to Prei next month.'));
    }

    public function test_contact_form_still_succeeds_when_telegram_rejects_the_notification(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '-1001234567890',
        ]);
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => false], 500),
        ]);

        $this->post('/contact', [
            'name' => 'Sokha',
            'email' => 'sokha@example.com',
            'message' => 'I would like to plan a trip to Prei next month.',
        ])->assertRedirect('/contact')
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'sokha@example.com']);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->from('/contact')
            ->post('/contact', ['name' => '', 'email' => 'not-an-email', 'message' => 'short'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_sitemap_lists_public_urls(): void
    {
        $destination = Destination::factory()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('destinations.show', $destination), false);
    }
}
