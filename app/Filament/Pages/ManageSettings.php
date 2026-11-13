<?php

namespace App\Filament\Pages;

use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Setting;
use App\Support\CloudinaryImageStorage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $slug = 'settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog;

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.manage-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    /**
     * Settings keys mapped to their group, used when persisting.
     *
     * @var array<string, string>
     */
    private const SETTING_GROUPS = [
        'site_name' => 'general',
        'logo' => 'general',
        'favicon' => 'general',
        'contact_phone' => 'contact',
        'contact_email' => 'contact',
        'contact_address' => 'contact',
        'contact_telegram' => 'contact',
        'contact_whatsapp' => 'contact',
        'social_facebook' => 'social',
        'social_youtube' => 'social',
        'social_tiktok' => 'social',
        'social_instagram' => 'social',
        'seo_default_title' => 'seo',
        'seo_default_description' => 'seo',
    ];

    public static function getNavigationLabel(): string
    {
        return __('admin.settings.label');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.system');
    }

    public function getTitle(): string
    {
        return __('admin.settings.label');
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill($this->settingsState());
    }

    /**
     * Current settings mapped to the form state.
     *
     * @return array<string, mixed>
     */
    private function settingsState(): array
    {
        $state = [];

        foreach (self::SETTING_GROUPS as $key => $group) {
            $state[$key] = Setting::get($key);
        }

        return $state;
    }

    /**
     * Delete an uploaded branding file and clear its setting.
     */
    private function removeBrandingFile(string $key): void
    {
        $path = Setting::get($key);

        if (is_string($path) && $path !== '') {
            app(CloudinaryImageStorage::class)->delete($path);
        }

        Setting::set($key, null, self::SETTING_GROUPS[$key]);
        Setting::flushCache();

        $this->form->fill($this->settingsState());

        Notification::make()
            ->title(__('admin.settings.removed'))
            ->success()
            ->send();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('settings')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('admin.settings.general'))
                            ->schema([
                                TranslationFields::pair('site_name', __('admin.settings.site_name')),
                                ImageUpload::make('logo', __('admin.settings.logo'), 'settings')
                                    ->helperText(__('admin.settings.logo_hint')),
                                FileUpload::make('favicon')
                                    ->label(__('admin.settings.favicon'))
                                    ->helperText(__('admin.settings.favicon_hint'))
                                    ->disk('public')
                                    ->directory('settings')
                                    ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/x-icon'])
                                    ->maxSize(1024),
                            ]),
                        Tab::make(__('admin.settings.contact'))
                            ->schema([
                                TextInput::make('contact_phone')
                                    ->label(__('admin.common.phone'))
                                    ->tel()
                                    ->maxLength(50),
                                TextInput::make('contact_email')
                                    ->label(__('admin.common.email'))
                                    ->email()
                                    ->maxLength(255),
                                TranslationFields::pair('contact_address', __('admin.settings.address'), 'textarea'),
                                TextInput::make('contact_telegram')
                                    ->label(__('admin.common.telegram'))
                                    ->maxLength(255),
                                TextInput::make('contact_whatsapp')
                                    ->label(__('admin.settings.whatsapp'))
                                    ->maxLength(50),
                            ]),
                        Tab::make(__('admin.settings.social'))
                            ->schema([
                                TextInput::make('social_facebook')
                                    ->label(__('admin.common.facebook'))
                                    ->url()
                                    ->maxLength(255),
                                TextInput::make('social_youtube')
                                    ->label(__('admin.settings.youtube'))
                                    ->url()
                                    ->maxLength(255),
                                TextInput::make('social_tiktok')
                                    ->label(__('admin.settings.tiktok'))
                                    ->url()
                                    ->maxLength(255),
                                TextInput::make('social_instagram')
                                    ->label(__('admin.settings.instagram'))
                                    ->url()
                                    ->maxLength(255),
                            ]),
                        Tab::make(__('admin.settings.seo'))
                            ->schema([
                                TranslationFields::pair('seo_default_title', __('admin.settings.seo_title')),
                                TranslationFields::pair('seo_default_description', __('admin.settings.seo_description'), 'textarea'),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('removeLogo')
                ->label(__('admin.settings.remove_logo'))
                ->icon(Heroicon::OutlinedTrash)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(__('admin.settings.remove_logo'))
                ->modalDescription(__('admin.settings.remove_confirm'))
                ->visible(fn (): bool => filled(Setting::get('logo')))
                ->action(fn () => $this->removeBrandingFile('logo')),
            Action::make('removeFavicon')
                ->label(__('admin.settings.remove_favicon'))
                ->icon(Heroicon::OutlinedTrash)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(__('admin.settings.remove_favicon'))
                ->modalDescription(__('admin.settings.remove_confirm'))
                ->visible(fn (): bool => filled(Setting::get('favicon')))
                ->action(fn () => $this->removeBrandingFile('favicon')),
            Action::make('save')
                ->label(__('admin.common.save'))
                ->icon(Heroicon::OutlinedCheck)
                ->action('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (self::SETTING_GROUPS as $key => $group) {
            Setting::set($key, $data[$key] ?? null, $group);
        }

        Setting::flushCache();

        Notification::make()
            ->title(__('admin.common.saved'))
            ->success()
            ->send();
    }
}
