<?php

namespace App\Filament\Resources\Destinations;

use App\Filament\Resources\Destinations\Pages\ManageDestinations;
use App\Filament\Support\ImageUpload;
use App\Models\Category;
use App\Models\Destination;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DestinationResource extends Resource
{
    protected static ?string $model = Destination::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function getModelLabel(): string
    {
        return __('admin.destination.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.destination.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function getNavigationBadge(): ?string
    {
        $drafts = Destination::query()->where('status', 'draft')->count();

        return $drafts > 0 ? (string) $drafts : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('admin.destination.drafts');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('destination')
                ->tabs([
                    Tab::make(__('admin.destination.tabs.general'))->schema([
                        Select::make('category_id')
                            ->label(__('admin.common.category'))
                            ->relationship('category', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Category $record): string => (string) $record->name)
                            ->searchable(['name->km', 'name->en'])
                            ->preload()
                            ->required(),
                        self::translationInput('name', 'km')->required(),
                        self::translationInput('name', 'en'),
                        TextInput::make('slug')
                            ->label(__('admin.common.slug'))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        self::localizedTextarea('summary', __('admin.destination.summary')),
                        Select::make('status')
                            ->label(__('admin.common.status'))
                            ->options([
                                'draft' => __('admin.common.draft'),
                                'published' => __('admin.common.published'),
                            ])
                            ->default('draft')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (?string $state, callable $set): void {
                                $set('is_published', $state === 'published');

                                if ($state === 'published') {
                                    $set('published_at', now());
                                }
                            }),
                        DateTimePicker::make('published_at')
                            ->label(__('admin.common.published_at'))
                            ->visible(fn (callable $get): bool => $get('status') === 'published'),
                        TextInput::make('views')
                            ->label(__('admin.common.views'))
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn (?Destination $record): bool => $record !== null),
                        Hidden::make('is_published'),
                        Toggle::make('is_featured')->label(__('admin.common.featured')),
                    ])->columns(2),
                    Tab::make(__('admin.destination.tabs.content'))->schema([
                        self::localizedEditor('description', __('admin.destination.description')),
                        self::localizedEditor('history', __('admin.destination.history')),
                        self::localizedTextarea('rules', __('admin.destination.rules')),
                    ])->columns(2),
                    Tab::make(__('admin.destination.tabs.location'))->schema([
                        TextInput::make('location_url')
                            ->label(__('admin.destination.location_url'))
                            ->helperText(__('admin.destination.location_url_hint'))
                            ->url()
                            ->maxLength(2048)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                                if (blank($state) || (filled($get('latitude')) && filled($get('longitude')))) {
                                    return;
                                }

                                $coordinates = self::extractCoordinates($state);

                                if ($coordinates === null) {
                                    return;
                                }

                                $set('latitude', $coordinates[0]);
                                $set('longitude', $coordinates[1]);
                            })
                            ->columnSpanFull(),
                        ViewField::make('map_picker')
                            ->label(__('admin.destination.map'))
                            ->view('filament.forms.components.destination-map-picker')
                            ->columnSpanFull(),
                        TextInput::make('latitude')->label('Latitude')->numeric()->step('0.0000001'),
                        TextInput::make('longitude')->label('Longitude')->numeric()->step('0.0000001'),
                        self::localizedTextarea('how_to_get_there', __('admin.destination.how_to_get_there')),
                    ])->columns(2),
                    Tab::make(__('admin.destination.tabs.visitor'))->schema([
                        TextInput::make('opening_hours')->label(__('admin.destination.opening_hours')),
                        TextInput::make('entrance_fee')
                            ->label(__('admin.destination.entrance_fee'))
                            ->numeric()
                            ->step('0.01')
                            ->prefix('$'),
                        CheckboxList::make('best_months')
                            ->label(__('admin.destination.best_months'))
                            ->options(__('admin.months'))
                            ->columns(4)
                            ->dehydrateStateUsing(fn (?array $state): array => array_map('intval', $state ?? []))
                            ->columnSpanFull(),
                        Select::make('difficulty')
                            ->label(__('admin.destination.difficulty'))
                            ->options(['easy' => 'Easy', 'moderate' => 'Moderate', 'hard' => 'Hard']),
                    ])->columns(2),
                    Tab::make(__('admin.destination.tabs.media'))->schema([
                        ImageUpload::make('cover_image', __('admin.destination.cover_image'), 'destinations'),
                        Repeater::make('images')
                            ->label(__('admin.destination.gallery'))
                            ->relationship()
                            ->schema([
                                ImageUpload::make('path', __('admin.common.image'), 'destinations/gallery')->required(),
                                TextInput::make('alt_text.km')->label(__('admin.common.alt_text').' · '.__('admin.common.km')),
                                TextInput::make('alt_text.en')->label(__('admin.common.alt_text').' · '.__('admin.common.en')),
                                TextInput::make('sort_order')->label(__('admin.common.sort_order'))->numeric()->default(0),
                                Toggle::make('is_cover')->label(__('admin.destination.is_cover')),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->columnSpanFull(),
                    ])->columns(2),
                    Tab::make(__('admin.destination.tabs.seo'))->schema([
                        self::translationInput('meta_title', 'km')->label(__('admin.destination.meta_title').' · '.__('admin.common.km')),
                        self::translationInput('meta_title', 'en')->label(__('admin.destination.meta_title').' · '.__('admin.common.en')),
                        self::localizedTextarea('meta_description', __('admin.destination.meta_description')),
                        ImageUpload::make('og_image', __('admin.destination.og_image'), 'destinations/seo'),
                    ])->columns(2),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label(__('admin.common.image'))
                    ->disk('public')
                    ->height(40)
                    ->square(),
                TextColumn::make('name')
                    ->label(__('admin.destination.name'))
                    ->searchable(['name->km', 'name->en'])
                    ->sortable(['name->km']),
                TextColumn::make('category.name')
                    ->label(__('admin.common.category'))
                    ->badge()
                    ->color('info'),
                ToggleColumn::make('is_featured')->label(__('admin.common.featured')),
                TextColumn::make('status')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('views')
                    ->label(__('admin.common.views'))
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label(__('admin.common.category'))
                    ->options(fn (): array => Category::query()
                        ->orderBy('sort_order')
                        ->get()
                        ->mapWithKeys(fn (Category $category): array => [$category->id => $category->name])
                        ->all()),
                SelectFilter::make('status')
                    ->label(__('admin.common.status'))
                    ->options([
                        'draft' => __('admin.common.draft'),
                        'published' => __('admin.common.published'),
                    ]),
                TernaryFilter::make('is_featured')->label(__('admin.common.featured')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label(__('admin.destination.publish'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each(fn (Destination $record) => $record->update([
                                'status' => 'published',
                                'is_published' => true,
                                'published_at' => $record->published_at ?? now(),
                            ]));
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')
                        ->label(__('admin.destination.unpublish'))
                        ->icon(Heroicon::OutlinedXCircle)
                        ->requiresConfirmation()
                        ->color('gray')
                        ->action(function (Collection $records): void {
                            $records->each(fn (Destination $record) => $record->update([
                                'status' => 'draft',
                                'is_published' => false,
                            ]));
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDestinations::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('category');
    }

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name->km', 'name->en', 'slug'];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            __('admin.common.category') => $record->category?->name ?? '—',
            __('admin.common.status') => __("admin.common.{$record->status}"),
        ];
    }

    private static function translationInput(string $field, string $locale): TextInput
    {
        return TextInput::make($field.'.'.$locale)
            ->label($locale === 'km' ? __('admin.common.km') : __('admin.common.en'))
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateHydrated(function (TextInput $component, mixed $record) use ($field, $locale): void {
                if (is_object($record) && method_exists($record, 'getTranslation')) {
                    $component->state($record->getTranslation($field, $locale, false));
                }
            })
            ->afterStateUpdated(function (mixed $state, callable $set, callable $get) use ($field): void {
                if ($field !== 'name' || blank($get('slug')) || blank($state)) {
                    return;
                }

                $slug = Str::slug($state);

                if (filled($slug)) {
                    $set('slug', $slug);
                }
            });
    }

    private static function localizedTextarea(string $field, string $label): Section
    {
        return Section::make($label)->schema([
            self::translationTextarea($field, 'km'),
            self::translationTextarea($field, 'en'),
        ])->columns(2)->columnSpanFull();
    }

    private static function translationTextarea(string $field, string $locale): Textarea
    {
        return Textarea::make($field.'.'.$locale)
            ->label($locale === 'km' ? __('admin.common.km') : __('admin.common.en'))
            ->rows(4)
            ->afterStateHydrated(function (Textarea $component, mixed $record) use ($field, $locale): void {
                if (is_object($record) && method_exists($record, 'getTranslation')) {
                    $component->state($record->getTranslation($field, $locale, false));
                }
            });
    }

    private static function localizedEditor(string $field, string $label): Section
    {
        return Section::make($label)->schema([
            self::translationEditor($field, 'km'),
            self::translationEditor($field, 'en'),
        ])->columns(2)->columnSpanFull();
    }

    private static function translationEditor(string $field, string $locale): RichEditor
    {
        return RichEditor::make($field.'.'.$locale)
            ->label($locale === 'km' ? __('admin.common.km') : __('admin.common.en'))
            ->columnSpanFull()
            ->afterStateHydrated(function (RichEditor $component, mixed $record) use ($field, $locale): void {
                if (is_object($record) && method_exists($record, 'getTranslation')) {
                    $component->state($record->getTranslation($field, $locale, false));
                }
            });
    }

    /**
     * Pull latitude/longitude out of a Google Maps style URL.
     *
     * @return array{0: float, 1: float}|null
     */
    private static function extractCoordinates(string $url): ?array
    {
        $patterns = [
            '/@(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll|center|query|destination)=(-?\d{1,3}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/i',
            '/!3d(-?\d{1,3}\.\d+)!4d(-?\d{1,3}\.\d+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches) === 1) {
                return [(float) $matches[1], (float) $matches[2]];
            }
        }

        return null;
    }
}
