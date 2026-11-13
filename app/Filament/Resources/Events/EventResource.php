<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\ManageEvents;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Event;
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
use Filament\Forms\Components\Hidden;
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

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    public static function getModelLabel(): string
    {
        return __('admin.event.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.event.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.publishing');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.event.label'))->schema([
                TranslationFields::input('title', 'km', required: true, generateSlug: true),
                TranslationFields::input('title', 'en'),
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('venue')->label(__('admin.common.venue')),
                DateTimePicker::make('starts_at')->label(__('admin.common.start_date'))->seconds(false),
                DateTimePicker::make('ends_at')
                    ->label(__('admin.common.end_date'))
                    ->seconds(false)
                    ->rules(['nullable', 'date', 'after:starts_at']),
                ImageUpload::make('image', __('admin.common.image'), 'events'),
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
                Toggle::make('is_active')
                    ->label(__('admin.common.active'))
                    ->default(true)
                    ->live()
                    ->afterStateUpdated(fn (bool $state, callable $set) => $set('is_published', $state)),
                Hidden::make('is_published')->default(false),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('description', __('admin.common.description'), 'textarea'),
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
                    ->label(__('admin.common.title'))
                    ->searchable(['title->km', 'title->en'])
                    ->sortable(['title->km']),
                TextColumn::make('venue')
                    ->label(__('admin.common.venue'))
                    ->searchable(),
                TextColumn::make('starts_at')
                    ->label(__('admin.common.start_date'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'warning'),
                ToggleColumn::make('is_active')->label(__('admin.common.active')),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('admin.common.status'))
                    ->options([
                        'draft' => __('admin.common.draft'),
                        'published' => __('admin.common.published'),
                    ]),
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
            ->defaultSort('starts_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEvents::route('/'),
        ];
    }
}
