<?php

namespace App\Filament\Resources\Trails;

use App\Filament\Resources\Trails\Pages\ManageTrails;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Destination;
use App\Models\Trail;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TrailResource extends Resource
{
    protected static ?string $model = Trail::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function getModelLabel(): string
    {
        return __('admin.trail.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.trail.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.trail.label'))->schema([
                TranslationFields::input('name', 'km', required: true, generateSlug: true),
                TranslationFields::input('name', 'en'),
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('destination_id')
                    ->label(__('admin.common.destination'))
                    ->relationship('destination', 'slug')
                    ->getOptionLabelFromRecordUsing(fn (Destination $record): string => (string) $record->name)
                    ->searchable(['name->km', 'name->en'])
                    ->preload(),
                TextInput::make('distance_km')->label(__('admin.trail.distance'))->numeric()->step('0.01'),
                TextInput::make('duration_minutes')->label(__('admin.trail.duration'))->numeric(),
                TextInput::make('elevation_m')->label(__('admin.trail.elevation'))->numeric(),
                Select::make('difficulty')
                    ->label(__('admin.common.difficulty'))
                    ->options(self::difficultyOptions())
                    ->default('easy'),
                Select::make('status')
                    ->label(__('admin.common.status'))
                    ->options([
                        'draft' => __('admin.common.draft'),
                        'published' => __('admin.common.published'),
                    ])
                    ->default('draft')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (?string $state, callable $set) => $set('is_published', $state === 'published')),
                Hidden::make('is_published')->default(false),
                ImageUpload::make('cover_image', __('admin.destination.cover_image'), 'trails'),
                FileUpload::make('map_gpx')
                    ->label(__('admin.trail.gpx'))
                    ->disk('public')
                    ->directory('trails/maps')
                    ->acceptedFileTypes(['application/gpx+xml', 'application/xml', 'text/xml', 'text/plain'])
                    ->maxSize(10240)
                    ->downloadable()
                    ->openable(),
                FileUpload::make('map_pdf')
                    ->label(__('admin.trail.pdf'))
                    ->disk('public')
                    ->directory('trails/maps')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240)
                    ->downloadable()
                    ->openable(),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('description', __('admin.common.description'), 'editor'),
            Section::make(__('admin.trail.packing_list'))->schema([
                Repeater::make('packing_list')
                    ->label(__('admin.trail.packing_list'))
                    ->schema([
                        TextInput::make('km')->label(__('admin.common.km'))->required(),
                        TextInput::make('en')->label(__('admin.common.en')),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->collapsible()
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ])->columnSpanFull(),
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
                    ->label(__('admin.common.name'))
                    ->searchable(['name->km', 'name->en'])
                    ->sortable(['name->km']),
                TextColumn::make('destination.name')
                    ->label(__('admin.common.destination'))
                    ->badge()
                    ->color('info'),
                TextColumn::make('distance_km')
                    ->label(__('admin.trail.distance'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('duration_minutes')
                    ->label(__('admin.trail.duration'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('difficulty')
                    ->label(__('admin.common.difficulty'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => match ($state) {
                        'easy' => 'success',
                        'moderate' => 'warning',
                        'hard' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('destination_id')
                    ->label(__('admin.common.destination'))
                    ->options(fn (): array => Destination::query()
                        ->orderBy('sort_order')
                        ->get()
                        ->mapWithKeys(fn (Destination $destination): array => [$destination->id => $destination->name])
                        ->all()),
                SelectFilter::make('difficulty')
                    ->label(__('admin.common.difficulty'))
                    ->options(self::difficultyOptions()),
                SelectFilter::make('status')
                    ->label(__('admin.common.status'))
                    ->options([
                        'draft' => __('admin.common.draft'),
                        'published' => __('admin.common.published'),
                    ]),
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
            'index' => ManageTrails::route('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function difficultyOptions(): array
    {
        return [
            'easy' => __('admin.common.easy'),
            'moderate' => __('admin.common.moderate'),
            'hard' => __('admin.common.hard'),
        ];
    }
}
