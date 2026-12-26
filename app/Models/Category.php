<?php

namespace App\Models;

use App\Support\Slug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description'])]
class Category extends Model
{
    protected static function booted(): void
    {
        static::creating(fn (Category $category) => $category->slug ??= Slug::unique($category, $category->name));
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
