<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static ?string $recordTitleAttribute = 'subject';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    public static function getModelLabel(): string
    {
        return __('admin.contact.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.contact.plural');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.system');
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = ContactMessage::query()->unread()->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('admin.contact.unread');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label(__('admin.common.name'))->disabled(),
            TextInput::make('email')->label(__('admin.common.email'))->disabled(),
            TextInput::make('phone')->label(__('admin.common.phone'))->disabled(),
            TextInput::make('subject')->label(__('admin.common.title'))->disabled(),
            Textarea::make('message')->label(__('admin.common.message'))->rows(8)->disabled()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.common.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('admin.common.email'))
                    ->searchable(),
                TextColumn::make('subject')
                    ->label(__('admin.common.title'))
                    ->searchable()
                    ->limit(50)
                    ->placeholder('—'),
                TextColumn::make('read_at')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => $state ? __('admin.common.read') : __('admin.common.unread'))
                    ->color(fn (mixed $state): string => $state ? 'success' : 'warning'),
                TextColumn::make('created_at')
                    ->label(__('admin.common.received_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')
                    ->label(__('admin.common.status'))
                    ->nullable()
                    ->trueLabel(__('admin.common.read'))
                    ->falseLabel(__('admin.common.unread')),
                Filter::make('received_at')
                    ->label(__('admin.common.date_range'))
                    ->schema([
                        DatePicker::make('from')->label(__('admin.common.from')),
                        DatePicker::make('until')->label(__('admin.common.until')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label(__('admin.common.view'))
                    ->schema([
                        TextInput::make('name')->label(__('admin.common.name')),
                        TextInput::make('email')->label(__('admin.common.email')),
                        TextInput::make('phone')->label(__('admin.common.phone')),
                        TextInput::make('subject')->label(__('admin.common.title')),
                        TextInput::make('created_at')
                            ->label(__('admin.common.received_at'))
                            ->formatStateUsing(fn (mixed $state): string => filled($state)
                                ? Carbon::parse($state)->format('Y-m-d H:i')
                                : ''),
                        Textarea::make('message')->label(__('admin.common.message'))->rows(8)->columnSpanFull(),
                    ]),
                Action::make('markAsRead')
                    ->label(__('admin.contact.mark_as_read'))
                    ->icon(Heroicon::OutlinedEnvelopeOpen)
                    ->color('success')
                    ->visible(fn (ContactMessage $record): bool => $record->isUnread())
                    ->action(fn (ContactMessage $record) => $record->markAsRead())
                    ->successNotificationTitle(__('admin.common.saved')),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markAsRead')
                        ->label(__('admin.contact.mark_as_read'))
                        ->icon(Heroicon::OutlinedEnvelopeOpen)
                        ->color('success')
                        ->action(function (Collection $records): void {
                            $records->each(fn (ContactMessage $record) => $record->markAsRead());
                        })
                        ->deselectRecordsAfterCompletion()
                        ->successNotificationTitle(__('admin.common.saved')),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactMessages::route('/'),
        ];
    }
}
