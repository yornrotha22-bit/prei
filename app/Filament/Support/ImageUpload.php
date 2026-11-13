<?php

namespace App\Filament\Support;

use App\Support\CloudinaryImageStorage;
use Closure;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

final class ImageUpload
{
    /**
     * Build an image upload that resizes, converts files to WebP, and stores them in Cloudinary.
     */
    public static function make(string $name, string $label, string $directory, bool $multiple = false): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('public')
            ->directory($directory)
            ->fetchFileInformation(false)
            ->image()
            ->imageEditor()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120)
            ->multiple($multiple)
            ->getUploadedFileUsing(function (BaseFileUpload $component, string $file): ?array {
                if (filter_var($file, FILTER_VALIDATE_URL) !== false) {
                    return [
                        'name' => basename((string) parse_url($file, PHP_URL_PATH)),
                        'size' => 0,
                        'type' => 'image/webp',
                        'url' => $file,
                    ];
                }

                $disk = $component->getDisk();

                if (! $disk->exists($file)) {
                    return null;
                }

                return [
                    'name' => basename($file),
                    'size' => $disk->size($file),
                    'type' => $disk->mimeType($file),
                    'url' => $disk->url($file),
                ];
            })
            ->deleteUploadedFileUsing(function (string $file): void {
                app(CloudinaryImageStorage::class)->delete($file);
            })
            ->saveUploadedFileUsing(self::saveToWebp($directory));
    }

    public static function saveToWebp(string $directory): Closure
    {
        return function (BaseFileUpload $component, TemporaryUploadedFile $file) use ($directory): string {
            $path = trim($directory, '/').'/'.Str::uuid().'.webp';

            $contents = Image::decodePath($file->getRealPath())
                ->scaleDown(2400, 2400)
                ->encode(new WebpEncoder(84));

            return app(CloudinaryImageStorage::class)->upload(
                (string) $contents,
                basename($path),
                'image/webp',
                $directory,
            );
        };
    }
}
