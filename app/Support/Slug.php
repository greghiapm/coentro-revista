<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /** Gera um slug único na tabela do modelo: "bolo", "bolo-2", "bolo-3"... */
    public static function unique(Model $model, string $text): string
    {
        $base = Str::slug(Str::limit($text, 200, '')) ?: 'item';
        $slug = $base;

        for ($n = 2; $model->newQuery()->where('slug', $slug)->whereKeyNot($model->getKey())->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }
}
