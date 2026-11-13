<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('pages.events.index', [
            'upcoming' => Event::query()
                ->where('is_published', true)
                ->where('starts_at', '>=', now()->startOfDay())
                ->orderBy('starts_at')
                ->get(),
            'past' => Event::query()
                ->where('is_published', true)
                ->where('starts_at', '<', now()->startOfDay())
                ->orderByDesc('starts_at')
                ->limit(6)
                ->get(),
        ]);
    }
}
