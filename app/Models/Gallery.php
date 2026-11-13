<?php

namespace App\Models;

use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory, SoftDeletes;

    use HasTranslations;

    public array $translatable = ['title', 'alt_text'];

    protected $fillable = ['title', 'image_path', 'alt_text', 'category', 'sort_order', 'is_active', 'is_published'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_published' => 'boolean'];
    }
}
