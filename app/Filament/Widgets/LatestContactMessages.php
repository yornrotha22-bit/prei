<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestContactMessages extends TableWidget
{
    protected static ?int $sort = 2;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.widgets.latest_messages'))
            ->query(ContactMessage::query()->latest())
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.common.name')),
                TextColumn::make('email')
                    ->label(__('admin.common.email')),
                TextColumn::make('subject')
                    ->label(__('admin.common.title'))
                    ->limit(40)
                    ->placeholder('—'),
                TextColumn::make('read_at')
                    ->label(__('admin.common.status'))
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => $state ? __('admin.common.read') : __('admin.common.unread'))
                    ->color(fn (mixed $state): string => $state ? 'success' : 'warning'),
                TextColumn::make('created_at')
                    ->label(__('admin.common.received_at'))
                    ->since(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label(__('admin.common.view'))
                    ->schema([
                        TextInput::make('name')->label(__('admin.common.name')),
                        TextInput::make('email')->label(__('admin.common.email')),
                        TextInput::make('phone')->label(__('admin.common.phone')),
                        TextInput::make('subject')->label(__('admin.common.title')),
                        Textarea::make('message')->label(__('admin.common.message'))->rows(8)->columnSpanFull(),
                    ]),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc');
    }
}
