<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('super_admin', 'web');
        Role::findOrCreate('editor', 'web');
    }

    public function test_active_user_with_role_can_access_the_panel(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('editor');

        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_inactive_user_cannot_access_the_panel(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $user->assignRole('super_admin');

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_user_without_a_role_cannot_access_the_panel(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_guest_is_redirected_away_from_the_panel(): void
    {
        $this->get('/admin')->assertRedirect();
    }

    public function test_login_page_shows_the_admin_brand_panel(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('fi-simple-main', false)
            ->assertSee('ចូលទៅក្នុងគណនីរបស់អ្នក');
    }

    public function test_login_page_uses_the_logo_uploaded_in_site_settings(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/site-logo.webp', 'test-image');
        Setting::set('logo', 'settings/site-logo.webp', 'general');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url('settings/site-logo.webp'), false)
            ->assertSee('class="fi-logo', false)
            ->assertDontSee('prei-auth-mark', false);
    }

    public function test_dashboard_login_sends_a_telegram_notification(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '-1001234567890',
        ]);
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $user = User::factory()->create([
            'name' => 'Dashboard Admin',
            'email' => 'admin@example.test',
        ]);
        $user->assignRole('super_admin');

        Event::dispatch(new Login('web', $user, false));

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.telegram.org/bottest-bot-token/sendMessage'
            && $request['chat_id'] === '-1001234567890'
            && str_contains($request['text'], 'Dashboard Admin')
            && str_contains($request['text'], 'admin@example.test'));
    }

    public function test_login_on_a_non_web_guard_does_not_notify_telegram(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '-1001234567890',
        ]);
        Http::fake();

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        Event::dispatch(new Login('api', $user, false));

        Http::assertNothingSent();
    }
}
