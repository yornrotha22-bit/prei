<?php

namespace App\Models;

use Database\Factories\ItineraryDayFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class ItineraryDay extends Model
{
    /** @use HasFactory<ItineraryDayFactory> */
    use HasFactory;

    use HasTranslations;

    public array $translatable = ['title', 'description', 'activities'];

    protected $fillable = ['itinerary_id', 'destination_id', 'day_number', 'time', 'title', 'description', 'icon', 'activities'];

    protected function casts(): array
    {
        return ['day_number' => 'integer'];
    }

    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
