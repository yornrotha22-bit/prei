<?php

namespace App\Filament\Resources\Galleries;

use App\Filament\Resources\Galleries\Pages\ManageGalleries;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Category;
use App\Models\Gallery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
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

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    public static function getModelLabel(): string
    {
        return __('admin.gallery.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.gallery.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.gallery.label'))->schema([
                ImageUpload::make('image_path', __('admin.common.image'), 'gallery')->required(),
                Select::make('category')
                    ->label(__('admin.common.category'))
                    ->options(fn (): array => self::categoryOptions())
                    ->searchable(),
                TextInput::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_published')
                    ->label(__('admin.common.published'))
                    ->default(true),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('title', __('admin.common.title')),
            TranslationFields::pair('alt_text', __('admin.common.alt_text')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label(__('admin.common.image'))
                    ->disk('public')
                    ->height(48)
                    ->square(),
                TextColumn::make('title')
                    ->label(__('admin.common.title'))
                    ->searchable(['title->km', 'title->en'])
                    ->sortable(['title->km']),
                TextColumn::make('category')
                    ->label(__('admin.common.category'))
                    ->badge()
                    ->color('info'),
                TextColumn::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->sortable(),
                ToggleColumn::make('is_published')->label(__('admin.common.published')),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label(__('admin.common.category'))
                    ->options(fn (): array => self::categoryOptions()),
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
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleries::route('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function categoryOptions(): array
    {
        return Category::query()
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (Category $category): array => [$category->slug => $category->name])
            ->all();
    }
}
