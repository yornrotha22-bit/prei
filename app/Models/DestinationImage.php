<?php

namespace App\Models;

use Database\Factories\DestinationImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class DestinationImage extends Model
{
    /** @use HasFactory<DestinationImageFactory> */
    use HasFactory;

    use HasTranslations;

    public array $translatable = ['alt_text'];

    protected $fillable = ['destination_id', 'path', 'alt_text', 'sort_order', 'is_cover'];

    protected function casts(): array
    {
        return ['is_cover' => 'boolean'];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
