<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Activity;
use App\Models\Restaurant;
use App\Models\Trail;
use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('pages.experiences.index', [
            'trails' => Trail::query()->where('is_published', true)->with('destination')->orderBy('name->km')->paginate(8, ['*'], 'trails_page')->fragment('trails'),
            'activities' => Activity::query()->where('is_published', true)->with('destination')->orderBy('name->km')->paginate(8, ['*'], 'activities_page')->fragment('activities'),
            'accommodations' => Accommodation::query()->where('is_published', true)->with('destination')->orderBy('name->km')->paginate(8, ['*'], 'accommodations_page')->fragment('accommodations'),
            'restaurants' => Restaurant::query()->where('is_published', true)->with('destination')->orderBy('name->km')->paginate(8, ['*'], 'restaurants_page')->fragment('restaurants'),
        ]);
    }
}
