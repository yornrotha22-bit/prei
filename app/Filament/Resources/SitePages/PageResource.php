<?php

namespace App\Filament\Resources\SitePages;

use App\Filament\Resources\SitePages\Pages\ManagePages;
use App\Filament\Support\TranslationFields;
use App\Models\Page;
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
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $slug = 'pages';

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getModelLabel(): string
    {
        return __('admin.page.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.page.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.publishing');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.page.label'))->schema([
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->helperText('about · conservation-rules · travel-info'),
                TranslationFields::input('title', 'km', required: true),
                TranslationFields::input('title', 'en'),
                TextInput::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->default(0),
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
                Hidden::make('is_published')->default(false),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('content', __('admin.common.content'), 'editor'),
            Section::make(__('admin.common.seo'))->schema([
                TranslationFields::input('meta_title', 'km')->label(__('admin.common.meta_title').' · '.__('admin.common.km')),
                TranslationFields::input('meta_title', 'en')->label(__('admin.common.meta_title').' · '.__('admin.common.en')),
                TranslationFields::textarea('meta_description', 'km')->label(__('admin.common.meta_description').' · '.__('admin.common.km')),
                TranslationFields::textarea('meta_description', 'en')->label(__('admin.common.meta_description').' · '.__('admin.common.en')),
            ])->columns(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('admin.common.title'))
                    ->searchable(['title->km', 'title->en'])
                    ->sortable(['title->km']),
                TextColumn::make('slug')
                    ->label(__('admin.common.slug'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'warning'),
                TextColumn::make('published_at')
                    ->label(__('admin.common.published_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label(__('admin.common.sort_order'))
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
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
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePages::route('/'),
        ];
    }
}
