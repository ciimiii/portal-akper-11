<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Buat slug unik untuk kolom tertentu pada model Eloquent.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(
        string $modelClass,
        string $value,
        ?int $ignoreId = null,
        string $column = 'slug',
    ): string {
        $base = Str::slug($value);
        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $counter = 2;

        while (self::exists($modelClass, $column, $slug, $ignoreId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /** @param class-string<Model> $modelClass */
    private static function exists(string $modelClass, string $column, string $slug, ?int $ignoreId): bool
    {
        return $modelClass::query()
            ->where($column, $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
