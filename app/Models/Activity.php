<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['name', 'description'];

    protected $fillable = ['destination_id', 'name', 'slug', 'description', 'duration', 'difficulty', 'icon', 'price_from', 'price_to', 'phone', 'telegram', 'facebook', 'latitude', 'longitude', 'image', 'is_active', 'is_published'];

    protected function casts(): array
    {
        return ['price_from' => 'decimal:2', 'price_to' => 'decimal:2', 'latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'is_active' => 'boolean', 'is_published' => 'boolean'];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
