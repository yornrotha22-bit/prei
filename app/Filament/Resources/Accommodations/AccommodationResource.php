<?php

namespace App\Filament\Resources\Accommodations;

use App\Filament\Resources\Accommodations\Pages\ManageAccommodations;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Accommodation;
use App\Models\Destination;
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
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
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
use Illuminate\Database\Eloquent\Builder;

class AccommodationResource extends Resource
{
    protected static ?string $model = Accommodation::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    public static function getModelLabel(): string
    {
        return __('admin.accommodation.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.accommodation.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.accommodation.label'))->schema([
                TranslationFields::input('name', 'km', required: true, generateSlug: true),
                TranslationFields::input('name', 'en'),
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('type')
                    ->label(__('admin.common.type'))
                    ->options(self::typeOptions()),
                Select::make('destination_id')
                    ->label(__('admin.common.destination'))
                    ->relationship('destination', 'slug')
                    ->getOptionLabelFromRecordUsing(fn (Destination $record): string => (string) $record->name)
                    ->searchable(['name->km', 'name->en'])
                    ->preload(),
                TextInput::make('price_from')
                    ->label(__('admin.common.price_from'))
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('price_to')
                    ->label(__('admin.common.price_to'))
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('phone')->label(__('admin.common.phone'))->tel(),
                TextInput::make('website')->label(__('admin.common.website'))->url(),
                TextInput::make('telegram')->label(__('admin.common.telegram')),
                TextInput::make('facebook')->label(__('admin.common.facebook'))->url(),
                Toggle::make('is_active')
                    ->label(__('admin.common.active'))
                    ->default(true)
                    ->live()
                    ->afterStateUpdated(fn (bool $state, callable $set) => $set('is_published', $state)),
                Hidden::make('is_published')->default(true),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('description', __('admin.common.description'), 'textarea'),
            Section::make(__('admin.common.location'))->schema([
                ViewField::make('map_picker')
                    ->label(__('admin.destination.map'))
                    ->view('filament.forms.components.destination-map-picker')
                    ->columnSpanFull(),
                TextInput::make('latitude')->label('Latitude')->numeric()->step('0.0000001'),
                TextInput::make('longitude')->label('Longitude')->numeric()->step('0.0000001'),
            ])->columns(2)->columnSpanFull(),
            Section::make(__('admin.common.images'))->schema([
                ImageUpload::make('image', __('admin.common.image'), 'accommodations'),
                ImageUpload::make('images', __('admin.common.images'), 'accommodations/gallery', multiple: true),
            ])->columns(2)->columnSpanFull(),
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
                TextColumn::make('name')
                    ->label(__('admin.common.name'))
                    ->searchable(['name->km', 'name->en'])
                    ->sortable(['name->km']),
                TextColumn::make('type')
                    ->label(__('admin.common.type'))
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => self::typeOptions()[$state] ?? (string) $state)
                    ->color('info'),
                TextColumn::make('destination.name')
                    ->label(__('admin.common.destination'))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('price_from')
                    ->label(__('admin.common.price_from'))
                    ->money('USD')
                    ->sortable(),
                ToggleColumn::make('is_active')->label(__('admin.common.active')),
            ])
            ->filters([
                SelectFilter::make('destination_id')
                    ->label(__('admin.common.destination'))
                    ->options(fn (): array => self::destinationOptions()),
                SelectFilter::make('type')
                    ->label(__('admin.common.type'))
                    ->options(self::typeOptions()),
                TernaryFilter::make('is_active')->label(__('admin.common.active')),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('destination');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAccommodations::route('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function typeOptions(): array
    {
        return [
            'guesthouse' => __('admin.accommodation.type_guesthouse'),
            'hotel' => __('admin.accommodation.type_hotel'),
            'homestay' => __('admin.accommodation.type_homestay'),
            'eco_lodge' => __('admin.accommodation.type_eco_lodge'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function destinationOptions(): array
    {
        return Destination::query()
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (Destination $destination): array => [$destination->id => $destination->name])
            ->all();
    }
}
