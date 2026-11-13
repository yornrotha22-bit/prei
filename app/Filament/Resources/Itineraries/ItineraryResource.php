<?php

namespace App\Filament\Resources\Itineraries;

use App\Filament\Resources\Itineraries\Pages\ManageItineraries;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Destination;
use App\Models\Itinerary;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ItineraryResource extends Resource
{
    protected static ?string $model = Itinerary::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public static function getModelLabel(): string
    {
        return __('admin.itinerary.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.itinerary.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.itinerary.label'))->schema([
                Select::make('type')
                    ->label(__('admin.itinerary.type'))
                    ->options(__('admin.itinerary.types'))
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (?string $state, callable $set) => $set('duration_days', match ($state) {
                        '2d1n' => 2,
                        '3d2n' => 3,
                        default => 1,
                    })),
                Hidden::make('duration_days')->default(1),
                TranslationFields::input('title', 'km', required: true, generateSlug: true),
                TranslationFields::input('title', 'en'),
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                ImageUpload::make('image', __('admin.common.image'), 'itineraries'),
                Toggle::make('is_published')
                    ->label(__('admin.common.published'))
                    ->default(true),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('summary', __('admin.itinerary.summary'), 'textarea'),
            Section::make(__('admin.itinerary.days'))->schema([
                Repeater::make('days')
                    ->label(__('admin.itinerary.days'))
                    ->relationship()
                    ->schema([
                        TextInput::make('day_number')
                            ->label(__('admin.itinerary.day_number'))
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        TextInput::make('time')->label(__('admin.itinerary.time'))->placeholder('08:00'),
                        TranslationFields::input('title', 'km', required: true),
                        TranslationFields::input('title', 'en'),
                        TranslationFields::textarea('description', 'km')->columnSpanFull(),
                        TranslationFields::textarea('description', 'en')->columnSpanFull(),
                        Select::make('destination_id')
                            ->label(__('admin.common.destination'))
                            ->relationship('destination', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Destination $record): string => (string) $record->name)
                            ->searchable(['name->km', 'name->en'])
                            ->preload(),
                        TextInput::make('icon')->label(__('admin.itinerary.icon')),
                        TranslationFields::tags('activities', 'km')->columnSpanFull(),
                        TranslationFields::tags('activities', 'en')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->orderColumn('day_number')
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => self::dayLabel($state))
                    ->defaultItems(1)
                    ->columnSpanFull(),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label(__('admin.common.image'))
                    ->disk('public')
                    ->height(40)
                    ->square(),
                TextColumn::make('title')
                    ->label(__('admin.itinerary.label'))
                    ->searchable(['title->km', 'title->en'])
                    ->sortable(['title->km']),
                TextColumn::make('type')
                    ->label(__('admin.itinerary.type'))
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => __('admin.itinerary.types')[$state] ?? (string) $state)
                    ->color('info'),
                TextColumn::make('duration_days')
                    ->label(__('admin.itinerary.duration_days'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('days_count')
                    ->label(__('admin.itinerary.days_count'))
                    ->counts('days')
                    ->badge()
                    ->color('gray'),
                ToggleColumn::make('is_published')->label(__('admin.common.published')),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('admin.itinerary.type'))
                    ->options(__('admin.itinerary.types')),
                TernaryFilter::make('is_published')->label(__('admin.common.published')),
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
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageItineraries::route('/'),
        ];
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private static function dayLabel(array $state): ?string
    {
        $title = $state['title'] ?? null;

        if (is_array($title)) {
            $title = $title['km'] ?? $title['en'] ?? null;
        }

        if (blank($title)) {
            return null;
        }

        return '#'.($state['day_number'] ?? '?').' · '.$title;
    }
}
