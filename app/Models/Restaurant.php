<?php

namespace App\Models;

use Database\Factories\RestaurantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Restaurant extends Model
{
    /** @use HasFactory<RestaurantFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['name', 'description', 'cuisine'];

    protected $fillable = ['destination_id', 'name', 'slug', 'description', 'cuisine', 'phone', 'telegram', 'facebook', 'opening_hours', 'price_from', 'price_to', 'latitude', 'longitude', 'image', 'images', 'is_active', 'is_published'];

    protected function casts(): array
    {
        return ['price_from' => 'decimal:2', 'price_to' => 'decimal:2', 'latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'images' => 'array', 'is_active' => 'boolean', 'is_published' => 'boolean'];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
