<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_are_stored_and_read_back_as_arrays(): void
    {
        Setting::set('site_name', ['en' => 'Prei', 'km' => 'ព្រៃ'], 'general');

        $this->assertSame(['en' => 'Prei', 'km' => 'ព្រៃ'], Setting::get('site_name'));
    }

    public function test_flushing_the_cache_picks_up_direct_database_changes(): void
    {
        Setting::set('contact_phone', '+855 12 345 678', 'contact');
        Setting::get('contact_phone');

        Setting::query()->where('key', 'contact_phone')->update(['value' => json_encode('+855 99 999 999')]);

        $this->assertSame('+855 12 345 678', Setting::get('contact_phone'));

        Setting::flushCache();

        $this->assertSame('+855 99 999 999', Setting::get('contact_phone'));
    }

    public function test_missing_settings_fall_back_to_the_default_value(): void
    {
        $this->assertSame('fallback', Setting::get('does_not_exist', 'fallback'));
    }
}
