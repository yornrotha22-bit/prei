<?php

namespace App\Models;

use Database\Factories\TrailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Trail extends Model
{
    /** @use HasFactory<TrailFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['name', 'description'];

    protected $fillable = ['destination_id', 'name', 'slug', 'description', 'distance_km', 'duration_minutes', 'elevation_m', 'difficulty', 'map_pdf', 'map_gpx', 'cover_image', 'packing_list', 'status', 'is_published'];

    protected function casts(): array
    {
        return ['distance_km' => 'decimal:2', 'packing_list' => 'array', 'is_published' => 'boolean'];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
