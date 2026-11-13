<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['title', 'description'];

    protected $fillable = ['title', 'slug', 'description', 'venue', 'starts_at', 'ends_at', 'image', 'status', 'is_active', 'is_published'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean', 'is_published' => 'boolean'];
    }

    /**
     * @param  Builder<Event>  $query
     * @return Builder<Event>
     */
    public function scopeUpcoming(Builder $query, int $days = 30): Builder
    {
        return $query->whereBetween('starts_at', [now(), now()->addDays($days)])
            ->orderBy('starts_at');
    }
}
