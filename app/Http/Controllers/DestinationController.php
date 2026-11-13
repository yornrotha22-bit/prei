<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $category = (string) $request->query('category');
        $difficulty = (string) $request->query('difficulty');

        $destinations = Destination::query()
            ->published()
            ->with('category')
            ->when($category !== '', fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $category),
            ))
            ->when($difficulty !== '', fn ($query) => $query->where('difficulty', $difficulty))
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
            ->paginate(9)
            ->withQueryString();

        return view('pages.destinations.index', [
            'destinations' => $destinations,
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Destination $destination): View
    {
        abort_unless($destination->is_published, 404);

        $destination->incrementViews();

        $destination->load([
            'category',
            'images',
            'trails' => fn ($query) => $query->where('is_published', true),
            'activities' => fn ($query) => $query->where('is_published', true),
            'accommodations' => fn ($query) => $query->where('is_published', true),
            'restaurants' => fn ($query) => $query->where('is_published', true),
        ]);

        $related = Destination::query()
            ->published()
            ->whereKeyNot($destination->getKey())
            ->when($destination->category_id, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->orderByDesc('is_featured')
            ->limit(3)
            ->get();

        return view('pages.destinations.show', [
            'destination' => $destination,
            'related' => $related,
        ]);
    }
}
