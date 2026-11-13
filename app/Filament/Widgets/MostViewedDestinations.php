<?php

namespace App\Filament\Widgets;

use App\Models\Destination;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MostViewedDestinations extends TableWidget
{
    protected static ?int $sort = 5;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.widgets.most_viewed_destinations'))
            ->query(Destination::query()->orderByDesc('views'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.common.name'))
                    ->getStateUsing(fn (Destination $record): string => (string) $record->name)
                    ->limit(50),
                TextColumn::make('category.name')
                    ->label(__('admin.common.category'))
                    ->getStateUsing(fn (Destination $record): string => (string) $record->category?->name)
                    ->placeholder('—'),
                TextColumn::make('views')
                    ->label(__('admin.common.views'))
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultPaginationPageOption(5)
            ->paginated([5, 10]);
    }
}
