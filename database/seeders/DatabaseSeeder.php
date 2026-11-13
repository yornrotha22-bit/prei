<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Activity;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\Page;
use App\Models\Post;
use App\Models\Restaurant;
use App\Models\Setting;
use App\Models\Trail;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['mountains', 'Mountains', 'ភ្នំ', 'mountain'],
            ['forests', 'Forests', 'ព្រៃឈើ', 'tree'],
            ['waterfalls', 'Waterfalls', 'ទឹកជ្រោះ', 'waterfall'],
            ['lakes-streams', 'Lakes & Streams', 'បឹង និងស្ទឹង', 'waves'],
            ['ancient-temples', 'Ancient Temples', 'ប្រាសាទបុរាណ', 'landmark'],
        ])->mapWithKeys(function (array $category): array {
            $model = Category::updateOrCreate(['slug' => $category[0]], [
                'name' => ['en' => $category[1], 'km' => $category[2]],
                'description' => ['en' => 'Discover the landscapes and heritage of the Prei region.', 'km' => 'ស្វែងយល់ពីទេសភាព និងបេតិកភណ្ឌក្នុងតំបន់ព្រៃ។'],
                'icon' => $category[3],
                'is_active' => true,
            ]);

            return [$category[0] => $model];
        });

        $destinations = collect([
            ['prei-mountain-viewpoint', 'Prei Mountain Viewpoint', 'ចំណុចទស្សនាទេសភាពភ្នំព្រៃ', 'mountains', 12.1200, 104.1200],
            ['forest-canopy-trail', 'Forest Canopy Trail', 'ផ្លូវដើរក្នុងព្រៃ', 'forests', 12.1300, 104.1300],
            ['stone-step-falls', 'Stone Step Waterfall', 'ទឹកជ្រោះថ្មជាន់', 'waterfalls', 12.1400, 104.1400],
            ['quiet-lake', 'Quiet Lake', 'បឹងស្ងប់ស្ងាត់', 'lakes-streams', 12.1500, 104.1500],
            ['old-stone-sanctuary', 'Old Stone Sanctuary', 'ប្រាសាទថ្មបុរាណ', 'ancient-temples', 12.1600, 104.1600],
        ])->map(function (array $destination) use ($categories): Destination {
            return Destination::updateOrCreate(['slug' => $destination[0]], [
                'category_id' => $categories[$destination[3]]->id,
                'name' => ['en' => $destination[1], 'km' => $destination[2]],
                'summary' => ['en' => 'A peaceful place to enjoy the landscapes and local heritage of Prei.', 'km' => 'ទីកន្លែងស្ងប់ស្ងាត់សម្រាប់រីករាយជាមួយទេសភាព និងបេតិកភណ្ឌក្នុងតំបន់ព្រៃ។'],
                'description' => ['en' => 'Take time to explore this natural and cultural landscape respectfully. Ask local guides about current access conditions before you travel.', 'km' => 'សូមចំណាយពេលស្វែងយល់ពីទេសភាពធម្មជាតិ និងវប្បធម៌ដោយការគោរព។ សាកសួរមគ្គុទ្ទេសក៍ក្នុងតំបន់អំពីស្ថានភាពផ្លូវមុនពេលធ្វើដំណើរ។'],
                'history' => ['en' => 'Local stories and heritage are best shared by community guides.', 'km' => 'រឿងរ៉ាវ និងបេតិកភណ្ឌក្នុងតំបន់ត្រូវបានចែករំលែកល្អបំផុតដោយមគ្គុទ្ទេសក៍សហគមន៍។'],
                'how_to_get_there' => ['en' => 'Confirm directions and road conditions with a local guide before departure.', 'km' => 'សូមបញ្ជាក់ផ្លូវ និងស្ថានភាពដំណើរជាមួយមគ្គុទ្ទេសក៍ក្នុងតំបន់មុនចេញដំណើរ។'],
                'rules' => ['en' => 'Stay on marked paths, take all rubbish with you, and respect sacred places and local communities.', 'km' => 'សូមដើរតាមផ្លូវដែលបានកំណត់ យកសំរាមត្រឡប់ទៅវិញ និងគោរពទីសក្ការៈ និងសហគមន៍មូលដ្ឋាន។'],
                'latitude' => $destination[4],
                'longitude' => $destination[5],
                'location_url' => 'https://www.google.com/maps/search/?api=1&query='.$destination[4].','.$destination[5],
                'opening_hours' => 'Daylight hours; confirm locally',
                'entrance_fee' => 0,
                'best_season' => 'November–February',
                'difficulty' => 'easy',
                'is_featured' => true,
                'status' => 'published',
                'is_published' => true,
                'published_at' => now(),
                'best_months' => [11, 12, 1, 2],
            ]);
        });

        Activity::updateOrCreate(['slug' => 'guided-nature-walk'], [
            'destination_id' => $destinations[1]->id,
            'name' => ['en' => 'Guided Nature Walk', 'km' => 'ដើរទស្សនាធម្មជាតិជាមួយមគ្គុទ្ទេសក៍'],
            'description' => ['en' => 'Explore the forest at a gentle pace with a local guide.', 'km' => 'ស្វែងយល់ពីព្រៃឈើដោយដើរយឺតៗជាមួយមគ្គុទ្ទេសក៍ក្នុងតំបន់។'],
            'duration' => '2–3 hours', 'difficulty' => 'easy', 'icon' => 'footprints', 'is_active' => true, 'is_published' => true,
        ]);

        Trail::updateOrCreate(['slug' => 'prei-forest-loop'], [
            'destination_id' => $destinations[1]->id,
            'name' => ['en' => 'Prei Forest Loop', 'km' => 'ផ្លូវដើរជុំវិញព្រៃព្រៃ'],
            'description' => ['en' => 'A sample route; check local access and conditions before setting out.', 'km' => 'ផ្លូវគំរូ សូមពិនិត្យការអនុញ្ញាត និងស្ថានភាពផ្លូវក្នុងតំបន់មុនចេញដំណើរ។'],
            'distance_km' => 4.5, 'duration_minutes' => 120, 'elevation_m' => 180,
            'difficulty' => 'easy', 'status' => 'published', 'is_published' => true,
        ]);

        Trail::updateOrCreate(['slug' => 'stone-step-waterfall-loop'], [
            'destination_id' => $destinations[2]->id,
            'name' => ['en' => 'Stone Step Waterfall Loop', 'km' => 'ផ្លូវដើរជុំវិញទឹកជ្រោះថ្មជាន់'],
            'description' => ['en' => 'A shorter loop around the waterfall; wear shoes with good grip and check water levels locally.', 'km' => 'ផ្លូវដើរខ្លីជុំវិញទឹកជ្រោះ។ សូមពាក់ស្បែកជើងដែលកាន់ជើង និងពិនិត្យកម្រិតទឹកក្នុងតំបន់។'],
            'distance_km' => 2.8, 'duration_minutes' => 90, 'elevation_m' => 90,
            'difficulty' => 'moderate', 'status' => 'published', 'is_published' => true,
            'packing_list' => [
                ['km' => 'ទឹកផឹក', 'en' => 'Drinking water'],
                ['km' => 'ស្បែកជើងការពាររអិល', 'en' => 'Grippy shoes'],
            ],
        ]);

        Accommodation::updateOrCreate(['slug' => 'prei-community-guesthouse'], [
            'destination_id' => $destinations[0]->id,
            'name' => ['en' => 'Prei Community Guesthouse', 'km' => 'ផ្ទះសំណាក់សហគមន៍ព្រៃ'],
            'description' => ['en' => 'Sample listing for locally managed accommodation.', 'km' => 'គំរូព័ត៌មានកន្លែងស្នាក់នៅដែលគ្រប់គ្រងដោយសហគមន៍ក្នុងតំបន់។'],
            'type' => 'guesthouse', 'price_from' => 15, 'is_active' => true, 'is_published' => true,
        ]);

        Restaurant::updateOrCreate(['slug' => 'prei-local-kitchen'], [
            'destination_id' => $destinations[0]->id,
            'name' => ['en' => 'Prei Local Kitchen', 'km' => 'ម្ហូបក្នុងតំបន់ព្រៃ'],
            'description' => ['en' => 'Sample listing for locally prepared Cambodian food.', 'km' => 'គំរូព័ត៌មានអាហារខ្មែរដែលរៀបចំក្នុងតំបន់។'],
            'cuisine' => ['en' => 'Cambodian', 'km' => 'ម្ហូបខ្មែរ'], 'is_active' => true, 'is_published' => true,
        ]);

        foreach ([1, 2, 3] as $days) {
            $itinerary = Itinerary::updateOrCreate(['slug' => "{$days}-day-prei-journey"], [
                'title' => ['en' => [1 => 'One Day in Prei', 2 => 'Prei Weekend Escape', 3 => 'Three Days in Prei'][$days], 'km' => [1 => 'ដំណើរកម្សាន្តមួយថ្ងៃនៅព្រៃ', 2 => 'ដំណើរកម្សាន្តចុងសប្តាហ៍នៅព្រៃ', 3 => 'ដំណើរកម្សាន្តបីថ្ងៃនៅព្រៃ'][$days]],
                'summary' => ['en' => 'A flexible sample itinerary. Confirm transport and opening details locally.', 'km' => 'កម្មវិធីដំណើរកម្សាន្តគំរូដែលអាចបត់បែនបាន។ សូមបញ្ជាក់ព័ត៌មានធ្វើដំណើរ និងម៉ោងបើកជាមួយអ្នកក្នុងតំបន់។'],
                'duration_days' => $days, 'type' => [1 => '1_day', 2 => '2d1n', 3 => '3d2n'][$days], 'is_published' => true,
            ]);

            for ($day = 1; $day <= $days; $day++) {
                ItineraryDay::updateOrCreate(['itinerary_id' => $itinerary->id, 'day_number' => $day], [
                    'destination_id' => $destinations[$day - 1]->id,
                    'title' => ['en' => "Day {$day}: Explore Prei", 'km' => "ថ្ងៃទី {$day}: ស្វែងយល់ពីព្រៃ"],
                    'description' => ['en' => 'Enjoy a scenic visit and leave time to meet local hosts.', 'km' => 'រីករាយជាមួយការទស្សនាទេសភាព និងទុកពេលជួបជាមួយម្ចាស់ផ្ទះក្នុងតំបន់។'],
                    'time' => '08:00',
                    'icon' => 'sun',
                    'activities' => ['en' => ['Scenic walk', 'Local meal'], 'km' => ['ដើរទស្សនាទេសភាព', 'ទទួលទានអាហារក្នុងតំបន់']],
                ]);
            }
        }

        Post::updateOrCreate(['slug' => 'travel-gently-in-prei'], [
            'title' => ['en' => 'Travel Gently in Prei', 'km' => 'ដំណើរកម្សាន្តប្រកបដោយការទទួលខុសត្រូវនៅព្រៃ'],
            'excerpt' => ['en' => 'Small choices help protect local places and support community hosts.', 'km' => 'ការជ្រើសរើសតូចៗអាចជួយថែរក្សាតំបន់ និងគាំទ្រសហគមន៍ម្ចាស់ផ្ទះ។'],
            'body' => ['en' => 'Stay on marked routes, reduce single-use plastic, and ask before photographing people or sacred places.', 'km' => 'សូមដើរតាមផ្លូវដែលបានកំណត់ កាត់បន្ថយការប្រើប្លាស្ទិកតែម្តង និងសុំការអនុញ្ញាតមុនថតរូបមនុស្ស ឬទីសក្ការៈ។'],
            'tags' => ['responsible travel', 'community'],
            'status' => 'published',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Event::updateOrCreate(['slug' => 'prei-community-cleanup'], [
            'title' => ['en' => 'Community Clean-up Day', 'km' => 'ថ្ងៃសម្អាតសហគមន៍'],
            'description' => ['en' => 'Sample event; dates and participation details are managed by local organizers.', 'km' => 'ព្រឹត្តិការណ៍គំរូ កាលបរិច្ឆេទ និងព័ត៌មានចូលរួមត្រូវបានគ្រប់គ្រងដោយអ្នករៀបចំក្នុងតំបន់។'],
            'venue' => 'Prei Community', 'starts_at' => now()->addDays(12)->setTime(8, 0), 'ends_at' => now()->addDays(12)->setTime(16, 0), 'status' => 'published', 'is_active' => true, 'is_published' => true,
        ]);

        Gallery::updateOrCreate(['image_path' => 'gallery/sample-landscape.webp'], [
            'title' => ['en' => 'Prei landscape', 'km' => 'ទេសភាពព្រៃ'],
            'alt_text' => ['en' => 'Green Cambodian landscape', 'km' => 'ទេសភាពពណ៌បៃតងនៅកម្ពុជា'],
            'category' => 'mountains', 'is_published' => true,
        ]);

        $faqs = [
            ['en' => 'When is the best time to visit?', 'km' => 'តើពេលណាជាពេលវេលាល្អបំផុតសម្រាប់មកទស្សនា?',
                'answer_en' => 'November to February is generally cooler. Conditions can vary, so check locally before travelling.', 'answer_km' => 'ចាប់ពីខែវិច្ឆិកាដល់ខែកុម្ភៈ ជាទូទៅមានអាកាសធាតុត្រជាក់ជាង។ សូមពិនិត្យស្ថានភាពក្នុងតំបន់មុនធ្វើដំណើរ។'],
            ['en' => 'Do I need a local guide?', 'km' => 'តើខ្ញុំត្រូវការមគ្គុទ្ទេសក៍ក្នុងតំបន់ឬ?',
                'answer_en' => 'We recommend a local guide for trails, remote waterfalls, and temple sites.', 'answer_km' => 'យើងសូមណែនាំឱ្យប្រើមគ្គុទ្ទេសក៍ក្នុងតំបន់សម្រាប់ផ្លូវដើរ ទឹកជ្រោះឆ្ងាយ និងប្រាសាទបុរាណ។'],
            ['en' => 'What should I bring?', 'km' => 'តើខ្ញុំគួរយកអ្វីទៅជាមួយ?',
                'answer_en' => 'Bring water, sun protection, sturdy shoes, and a bag for your rubbish.', 'answer_km' => 'សូមយកទឹក សម្ភារៈការពារកម្តៅថ្ងៃ ស្បែកជើងរឹងមាំ និងថង់សម្រាប់សំរាមរបស់អ្នក។'],
            ['en' => 'Are the temples active religious sites?', 'km' => 'តើប្រាសាទទាំងនោះជាទីសក្ការៈសកម្មឬ?',
                'answer_en' => 'Yes. Dress respectfully, remove shoes where required, and ask before photographing.', 'answer_km' => 'បាទ/ចាស។ សូមស្លៀកពាក់ឱ្យសមរម្យ ដោះស្បែកជើងតាមការណែនាំ និងសុំការអនុញ្ញាតមុនថតរូប។'],
            ['en' => 'How can I support the community?', 'km' => 'តើខ្ញុំអាចជួយសហគមន៍ដោយរបៀបណា?',
                'answer_en' => 'Hire local guides, buy from local sellers, and stay in community-run accommodation.', 'answer_km' => 'ជួលមគ្គុទ្ទេសក៍ក្នុងតំបន់ ទិញពីអ្នកលក់ក្នុងតំបន់ និងស្នាក់នៅកន្លែងដែលគ្រប់គ្រងដោយសហគមន៍។'],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::updateOrCreate(['question->en' => $faq['en']], [
                'question' => ['en' => $faq['en'], 'km' => $faq['km']],
                'answer' => ['en' => $faq['answer_en'], 'km' => $faq['answer_km']],
                'sort_order' => $index + 1,
                'is_active' => true,
                'is_published' => true,
            ]);
        }

        $pages = [
            ['about', 'About Prei', 'អំពីព្រៃ', 'Prei is a nature and heritage destination. This sample content can be edited in the admin panel.', 'ព្រៃគឺជាគោលដៅធម្មជាតិ និងបេតិកភណ្ឌ។ ខ្លឹមសារគំរូនេះអាចកែសម្រួលបានក្នុងផ្ទាំងគ្រប់គ្រង។'],
            ['conservation-rules', 'Conservation and Rules', 'ការអភិរក្ស និងបទបញ្ជា', 'Help protect the landscapes and heritage of Prei by following these guidelines.', 'សូមជួយការពារទេសភាព និងបេតិកភណ្ឌរបស់ព្រៃ ដោយអនុវត្តតាមការណែនាំទាំងនេះ។'],
            ['travel-info', 'Travel Information', 'ព័ត៌មានធ្វើដំណើរ', 'Practical travel information for visiting Prei responsibly.', 'ព័ត៌មានជាក់ស្តែងសម្រាប់ការធ្វើដំណើរទៅកាន់ព្រៃដោយទទួលខុសត្រូវ។'],
        ];

        foreach ($pages as $index => [$slug, $titleEn, $titleKm, $contentEn, $contentKm]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => ['en' => $titleEn, 'km' => $titleKm],
                'content' => ['en' => $contentEn, 'km' => $contentKm],
                'status' => 'published',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => $index + 1,
            ]);
        }

        Banner::updateOrCreate(['sort_order' => 0], [
            'headline' => ['en' => 'Discover the nature and heritage of Prei', 'km' => 'ស្វែងយល់ពីធម្មជាតិ និងបេតិកភណ្ឌនៃព្រៃ'],
            'subtitle' => ['en' => 'Mountains, forests, waterfalls, and ancient temples.', 'km' => 'ភ្នំ ព្រៃឈើ ទឹកជ្រោះ និងប្រាសាទបុរាណ។'],
            'cta_label' => ['en' => 'Explore destinations', 'km' => 'ស្វែងយល់គោលដៅ'],
            'cta_url' => '/destinations',
            'is_active' => true,
        ]);

        $settings = [
            ['site_name', ['en' => 'Prei Nature & Heritage', 'km' => 'ព្រៃ ធម្មជាតិ និងបេតិកភណ្ឌ'], 'general'],
            ['contact_phone', '+855 12 345 678', 'contact'],
            ['contact_email', 'hello@prei.test', 'contact'],
            ['contact_address', ['en' => 'Prei, Cambodia', 'km' => 'ព្រៃ ប្រទេសកម្ពុជា'], 'contact'],
            ['contact_telegram', '@prei', 'contact'],
            ['contact_whatsapp', '+855 12 345 678', 'contact'],
            ['social_facebook', 'https://facebook.com/', 'social'],
            ['social_youtube', 'https://youtube.com/', 'social'],
            ['social_tiktok', 'https://tiktok.com/', 'social'],
            ['social_instagram', 'https://instagram.com/', 'social'],
            ['seo_default_title', ['en' => 'Prei Nature & Heritage', 'km' => 'ព្រៃ ធម្មជាតិ និងបេតិកភណ្ឌ'], 'seo'],
            ['seo_default_description', ['en' => 'Discover mountains, forests, waterfalls, lakes, streams, and ancient temples in Prei.', 'km' => 'ស្វែងយល់ពីភ្នំ ព្រៃឈើ ទឹកជ្រោះ បឹង ស្ទឹង និងប្រាសាទបុរាណនៅព្រៃ។'], 'seo'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }

        Setting::flushCache();

        Role::findOrCreate('super_admin', 'web');
        Role::findOrCreate('editor', 'web');

        $superAdmin = User::updateOrCreate(['email' => 'admin@prei.test'], [
            'name' => 'Super Admin',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->syncRoles(['super_admin']);

        $editor = User::updateOrCreate(['email' => 'editor@prei.test'], [
            'name' => 'Content Editor',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $editor->syncRoles(['editor']);

        $contentEntities = [
            'Category',
            'Destination',
            'Trail',
            'Activity',
            'Accommodation',
            'Restaurant',
            'Itinerary',
            'Gallery',
            'Post',
            'Event',
            'Faq',
            'Page',
            'Banner',
        ];

        $actions = ['View', 'ViewAny', 'Create', 'Update', 'Delete', 'DeleteAny', 'Restore', 'RestoreAny', 'ForceDelete', 'ForceDeleteAny', 'Replicate', 'Reorder'];

        $editorPermissions = collect($contentEntities)
            ->flatMap(fn (string $entity): array => array_map(fn (string $action): string => $action.':'.$entity, $actions))
            ->merge(['ViewAny:ContactMessage', 'View:ContactMessage', 'Update:ContactMessage']);

        $editor->syncPermissions([]);

        Role::findByName('editor', 'web')->syncPermissions(
            Permission::query()->whereIn('name', $editorPermissions)->get()
        );

        ContactMessage::updateOrCreate(['email' => 'sokha@example.com'], [
            'name' => 'Sokha Chan',
            'phone' => '+855 92 111 222',
            'subject' => 'Question about the waterfall trail',
            'message' => 'Hello, is the waterfall trail open during the rainy season? Thank you.',
        ]);

        ContactMessage::updateOrCreate(['email' => 'dara@example.com'], [
            'name' => 'Dara Kim',
            'phone' => '+855 17 333 444',
            'subject' => 'ចង់សួរអំពីកន្លែងស្នាក់នៅ',
            'message' => 'តើមានផ្ទះសំណាក់ណាខ្លះនៅជិតគោលដៅទឹកជ្រោះ?',
            'read_at' => now(),
        ]);
    }
}
