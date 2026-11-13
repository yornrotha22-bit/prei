<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use Illuminate\Contracts\View\View;

class ItineraryController extends Controller
{
    public function index(): View
    {
        return view('pages.itineraries.index', [
            'itineraries' => Itinerary::query()
                ->where('is_published', true)
                ->withCount('days')
                ->orderBy('duration_days')
                ->get(),
        ]);
    }

    public function show(Itinerary $itinerary): View
    {
        abort_unless($itinerary->is_published, 404);

        $itinerary->load(['days' => fn ($query) => $query->orderBy('day_number')->orderBy('time'), 'days.destination']);

        return view('pages.itineraries.show', [
            'itinerary' => $itinerary,
        ]);
    }
}
