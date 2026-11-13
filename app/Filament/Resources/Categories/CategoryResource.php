<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    /** @var array<string, string> */
    private const ICON_OPTIONS = [
        'mountain' => 'Mountain',
        'tree' => 'Forest',
        'waterfall' => 'Waterfall',
        'waves' => 'Lake / Stream',
        'landmark' => 'Temple',
        'sun' => 'Sunrise',
        'map-pin' => 'Map pin',
        'sparkles' => 'Highlight',
    ];

    public static function getModelLabel(): string
    {
        return __('admin.category.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.category.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.category.label'))
                    ->schema([
                        self::translationInput('name', 'km')->required(),
                        self::translationInput('name', 'en'),
                        TextInput::make('slug')
                            ->label(__('admin.common.slug'))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('icon')
                            ->label(__('admin.category.icon'))
                            ->options(self::ICON_OPTIONS)
                            ->searchable()
                            ->native(false),
                        ColorPicker::make('color')
                            ->label(__('admin.category.color'))
                            ->default('#1F4D3A')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label(__('admin.common.sort_order'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label(__('admin.common.active'))
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make(__('admin.category.description'))
                    ->schema([
                        Textarea::make('description.km')->label(__('admin.common.km'))->rows(3),
                        Textarea::make('description.en')->label(__('admin.common.en'))->rows(3),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColorColumn::make('color')->label(__('admin.category.color')),
                TextColumn::make('name')
                    ->label(__('admin.category.name'))
                    ->searchable(['name->km', 'name->en'])
                    ->sortable(['name->km']),
                TextColumn::make('slug')
                    ->label(__('admin.common.slug'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('destinations_count')
                    ->label(__('admin.category.destinations_count'))
                    ->counts('destinations')
                    ->badge()
                    ->color('info'),
                TextColumn::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->sortable(),
                ToggleColumn::make('is_active')->label(__('admin.common.active')),
            ])
            ->filters([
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
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategories::route('/'),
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
            ->afterStateUpdated(function (mixed $state, callable $set, callable $get) use ($field, $locale): void {
                if ($field === 'name' && $locale === 'en' && blank($get('slug')) && filled($state)) {
                    $set('slug', Str::slug($state));
                }
            });
    }
}
