<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\DoughnutChartWidget;

class DestinationsByCategoryChart extends DoughnutChartWidget
{
    protected static ?int $sort = 4;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    public function getHeading(): ?string
    {
        return __('admin.widgets.destinations_by_category');
    }

    protected function getData(): array
    {
        $categories = Category::query()
            ->withCount('destinations')
            ->orderByDesc('destinations_count')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => __('admin.widgets.destinations'),
                    'data' => $categories->pluck('destinations_count')->all(),
                    'backgroundColor' => [
                        '#1f4d3a',
                        '#2f7a5b',
                        '#4fa37c',
                        '#7cc4a0',
                        '#a9dcc3',
                        '#d4eedd',
                    ],
                ],
            ],
            'labels' => $categories
                ->map(fn (Category $category): string => (string) $category->name)
                ->all(),
        ];
    }
}
