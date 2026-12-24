<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug
{
    /**
     * Buat slug unik dari judul/nama untuk model tertentu.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function for(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($source, 180, ''));
        $base = $base !== '' ? $base : 'item';

        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
