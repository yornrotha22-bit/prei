<?php

namespace App\Filament\Resources\Banners;

use App\Filament\Resources\Banners\Pages\ManageBanners;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Banner;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $recordTitleAttribute = 'headline';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    public static function getModelLabel(): string
    {
        return __('admin.banner.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.banner.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.publishing');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.banner.label'))->schema([
                TextInput::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('admin.common.active'))
                    ->default(true),
                DateTimePicker::make('starts_at')
                    ->label(__('admin.common.start_date'))
                    ->seconds(false),
                DateTimePicker::make('ends_at')
                    ->label(__('admin.common.end_date'))
                    ->seconds(false)
                    ->rules(['nullable', 'date', 'after:starts_at']),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('headline', __('admin.common.headline')),
            TranslationFields::pair('subtitle', __('admin.common.subtitle')),
            Section::make(__('admin.common.image'))->schema([
                ImageUpload::make('image', __('admin.common.image'), 'banners'),
                TextInput::make('video_url')
                    ->label(__('admin.common.video_url'))
                    ->url()
                    ->helperText('MP4 or YouTube link. Leave the image empty when using video.'),
            ])->columns(2)->columnSpanFull(),
            Section::make(__('admin.common.cta_label'))->schema([
                TranslationFields::input('cta_label', 'km'),
                TranslationFields::input('cta_label', 'en'),
                TextInput::make('cta_url')
                    ->label(__('admin.common.cta_url'))
                    ->maxLength(255)
                    ->columnSpanFull(),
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
                TextColumn::make('headline')
                    ->label(__('admin.common.headline'))
                    ->searchable(['headline->km', 'headline->en'])
                    ->sortable(['headline->km']),
                TextColumn::make('cta_label')
                    ->label(__('admin.common.cta_label')),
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
            'index' => ManageBanners::route('/'),
        ];
    }
}
