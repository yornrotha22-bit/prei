<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $search = trim((string) request('q'));
        $categorySlug = (string) request('category');

        $destinations = Destination::query()
            ->published()
            ->with('category')
            ->when($categorySlug !== '', fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug),
            ))
            ->when($search !== '', fn ($query) => $query->where(
                fn ($searchQuery) => $searchQuery
                    ->where('name->km', 'like', '%'.$search.'%')
                    ->orWhere('name->en', 'like', '%'.$search.'%')
                    ->orWhere('summary->km', 'like', '%'.$search.'%')
                    ->orWhere('summary->en', 'like', '%'.$search.'%'),
            ))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $bestMonths = Destination::query()
            ->published()
            ->pluck('best_months')
            ->flatten()
            ->filter()
            ->map(fn (mixed $month): int => (int) $month)
            ->unique()
            ->sort()
            ->values();

        return view('pages.home', [
            'banner' => Banner::query()->active()->orderBy('sort_order')->first(),
            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount(['destinations' => fn ($query) => $query->published()])
                ->orderBy('sort_order')
                ->get(),
            'destinations' => $destinations,
            'bestMonths' => $bestMonths,
        ]);
    }
}
