<?php

namespace App\Models;

use Database\Factories\ItineraryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Itinerary extends Model
{
    /** @use HasFactory<ItineraryFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['title', 'summary'];

    protected $fillable = ['type', 'title', 'slug', 'summary', 'duration_days', 'image', 'is_published'];

    protected function casts(): array
    {
        return ['duration_days' => 'integer', 'is_published' => 'boolean'];
    }

    public function days(): HasMany
    {
        return $this->hasMany(ItineraryDay::class)->orderBy('day_number');
    }
}
