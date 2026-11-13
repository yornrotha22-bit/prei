<?php

namespace App\Models;

use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Destination extends Model
{
    /** @use HasFactory<DestinationFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['name', 'summary', 'description', 'history', 'how_to_get_there', 'rules', 'meta_title', 'meta_description'];

    protected $fillable = ['category_id', 'name', 'slug', 'summary', 'description', 'history', 'how_to_get_there', 'rules', 'cover_image', 'latitude', 'longitude', 'location_url', 'opening_hours', 'entrance_fee', 'best_season', 'best_months', 'difficulty', 'is_featured', 'status', 'is_published', 'published_at', 'views', 'meta_title', 'meta_description', 'og_image', 'sort_order'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'entrance_fee' => 'decimal:2', 'best_months' => 'array', 'is_featured' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime', 'views' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(DestinationImage::class)->orderBy('sort_order');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function trails(): HasMany
    {
        return $this->hasMany(Trail::class);
    }

    public function accommodations(): HasMany
    {
        return $this->hasMany(Accommodation::class);
    }

    public function restaurants(): HasMany
    {
        return $this->hasMany(Restaurant::class);
    }

    /**
     * @param  Builder<Destination>  $query
     * @return Builder<Destination>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn (Builder $query): Builder => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /**
     * @param  Builder<Destination>  $query
     * @return Builder<Destination>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
