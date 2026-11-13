<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\ManagePosts;
use App\Filament\Support\ImageUpload;
use App\Filament\Support\TranslationFields;
use App\Models\Post;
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
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    public static function getModelLabel(): string
    {
        return __('admin.post.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.post.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.publishing');
    }

    public static function getNavigationBadge(): ?string
    {
        $drafts = Post::query()->where('status', 'draft')->count();

        return $drafts > 0 ? (string) $drafts : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('admin.post.drafts');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.post.label'))->schema([
                TranslationFields::input('title', 'km', required: true, generateSlug: true),
                TranslationFields::input('title', 'en'),
                TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                ImageUpload::make('cover_image', __('admin.common.cover_image'), 'posts'),
                TagsInput::make('tags')->label(__('admin.common.tags')),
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
                    ->visible(fn (?Post $record): bool => $record !== null),
                Hidden::make('is_published')->default(false),
            ])->columns(2)->columnSpanFull(),
            TranslationFields::pair('excerpt', __('admin.post.excerpt'), 'textarea'),
            TranslationFields::pair('body', __('admin.post.body'), 'editor'),
            Section::make(__('admin.common.seo'))->schema([
                TranslationFields::input('meta_title', 'km')->label(__('admin.common.meta_title').' · '.__('admin.common.km')),
                TranslationFields::input('meta_title', 'en')->label(__('admin.common.meta_title').' · '.__('admin.common.en')),
                TranslationFields::textarea('meta_description', 'km')->label(__('admin.common.meta_description').' · '.__('admin.common.km')),
                TranslationFields::textarea('meta_description', 'en')->label(__('admin.common.meta_description').' · '.__('admin.common.en')),
                ImageUpload::make('og_image', __('admin.common.og_image'), 'posts/seo'),
            ])->columns(2)->columnSpanFull(),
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
                TextColumn::make('title')
                    ->label(__('admin.common.title'))
                    ->searchable(['title->km', 'title->en'])
                    ->sortable(['title->km']),
                TextColumn::make('status')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.common.{$state}"))
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'warning'),
                TextColumn::make('published_at')
                    ->label(__('admin.common.published_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('views')
                    ->label(__('admin.common.views'))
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
                    BulkAction::make('publish')
                        ->label(__('admin.destination.publish'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each(fn (Post $record) => $record->update([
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
                            $records->each(fn (Post $record) => $record->update([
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
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePosts::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['title->km', 'title->en', 'slug'];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            __('admin.common.status') => __("admin.common.{$record->status}"),
        ];
    }
}
