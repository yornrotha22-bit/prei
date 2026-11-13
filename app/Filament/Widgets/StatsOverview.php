<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Trail;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $unreadMessages = ContactMessage::query()->unread()->count();

        return [
            Stat::make(__('admin.widgets.destinations'), Destination::query()->count())
                ->description(__('admin.common.published').': '.Destination::query()->published()->count())
                ->descriptionIcon('heroicon-o-map-pin')
                ->color('success'),
            Stat::make(__('admin.widgets.trails'), Trail::query()->where('is_published', true)->count())
                ->descriptionIcon('heroicon-o-map')
                ->color('info'),
            Stat::make(__('admin.widgets.posts'), Post::query()->count())
                ->description(__('admin.common.published').': '.Post::query()->published()->count())
                ->descriptionIcon('heroicon-o-newspaper')
                ->color('primary'),
            Stat::make(__('admin.widgets.gallery_items'), Gallery::query()->count())
                ->descriptionIcon('heroicon-o-photo')
                ->color('gray'),
            Stat::make(__('admin.widgets.unread_messages'), $unreadMessages)
                ->description($unreadMessages > 0 ? __('admin.contact.unread') : __('admin.common.read'))
                ->descriptionIcon('heroicon-o-envelope')
                ->color($unreadMessages > 0 ? 'danger' : 'success'),
        ];
    }
}
