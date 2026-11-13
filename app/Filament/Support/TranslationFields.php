<?php

namespace App\Filament\Support;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;

final class TranslationFields
{
    public static function input(string $field, string $locale, bool $required = false, bool $generateSlug = false): TextInput
    {
        return TextInput::make($field.'.'.$locale)
            ->label(self::localeLabel($locale))
            ->maxLength(255)
            ->required($required && $locale === 'km')
            ->live(onBlur: true)
            ->afterStateHydrated(function (TextInput $component, mixed $record) use ($field, $locale): void {
                self::hydrate($component, $record, $field, $locale);
            })
            ->afterStateUpdated(function (mixed $state, callable $set, callable $get) use ($generateSlug): void {
                if (! $generateSlug || blank($get('slug')) || blank($state)) {
                    return;
                }

                $slug = Str::slug($state);

                if (filled($slug)) {
                    $set('slug', $slug);
                }
            });
    }

    public static function textarea(string $field, string $locale): Textarea
    {
        return Textarea::make($field.'.'.$locale)
            ->label(self::localeLabel($locale))
            ->rows(4)
            ->afterStateHydrated(function (Textarea $component, mixed $record) use ($field, $locale): void {
                self::hydrate($component, $record, $field, $locale);
            });
    }

    public static function richEditor(string $field, string $locale): RichEditor
    {
        return RichEditor::make($field.'.'.$locale)
            ->label(self::localeLabel($locale))
            ->columnSpanFull()
            ->afterStateHydrated(function (RichEditor $component, mixed $record) use ($field, $locale): void {
                self::hydrate($component, $record, $field, $locale);
            });
    }

    public static function tags(string $field, string $locale): TagsInput
    {
        return TagsInput::make($field.'.'.$locale)
            ->label(self::localeLabel($locale))
            ->afterStateHydrated(function (TagsInput $component, mixed $record) use ($field, $locale): void {
                self::hydrate($component, $record, $field, $locale);
            });
    }

    /**
     * Build a section with Khmer and English versions of a field.
     */
    public static function pair(string $field, string $label, string $component = 'input'): Section
    {
        $components = match ($component) {
            'textarea' => [self::textarea($field, 'km'), self::textarea($field, 'en')],
            'editor' => [self::richEditor($field, 'km'), self::richEditor($field, 'en')],
            'tags' => [self::tags($field, 'km'), self::tags($field, 'en')],
            default => [self::input($field, 'km'), self::input($field, 'en')],
        };

        return Section::make($label)
            ->schema($components)
            ->columns(2)
            ->columnSpanFull();
    }

    private static function hydrate(mixed $component, mixed $record, string $field, string $locale): void
    {
        if (is_object($record) && method_exists($record, 'getTranslation')) {
            $component->state($record->getTranslation($field, $locale, false));
        }
    }

    private static function localeLabel(string $locale): string
    {
        return $locale === 'km' ? __('admin.common.km') : __('admin.common.en');
    }
}
