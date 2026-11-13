<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingEvents extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.widgets.upcoming_events'))
            ->query(Event::query()->upcoming(30)->orderBy('starts_at'))
            ->columns([
                TextColumn::make('title')
                    ->label(__('admin.common.title'))
                    ->getStateUsing(fn (Event $record): string => (string) $record->title)
                    ->limit(50),
                TextColumn::make('venue')
                    ->label(__('admin.common.venue'))
                    ->placeholder('—'),
                TextColumn::make('starts_at')
                    ->label(__('admin.common.start_date'))
                    ->dateTime(),
                TextColumn::make('ends_at')
                    ->label(__('admin.common.end_date'))
                    ->dateTime()
                    ->placeholder('—'),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5);
    }
}
