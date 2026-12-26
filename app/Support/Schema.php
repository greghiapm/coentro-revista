<?php

namespace App\Support;

use App\Enums\PostType;
use App\Models\Post;

/** Dados estruturados (schema.org) para os buscadores. */
class Schema
{
    /** @return array<string, mixed> */
    public static function post(Post $post): array
    {
        $common = [
            '@context' => 'https://schema.org',
            'image' => [$post->socialImage()],
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => $post->author->name, 'url' => route('authors.show', $post->author)],
            'description' => $post->meta_description ?: $post->excerpt,
        ];

        if ($post->type === PostType::Recipe && $post->recipe) {
            return $common + [
                '@type' => 'Recipe',
                'name' => $post->title,
                'recipeCategory' => $post->category->name,
                'keywords' => $post->tags->pluck('name')->implode(', '),
                'prepTime' => "PT{$post->recipe->prep_minutes}M",
                'cookTime' => "PT{$post->recipe->cook_minutes}M",
                'totalTime' => "PT{$post->recipe->totalMinutes()}M",
                'recipeYield' => "{$post->recipe->servings} porções",
                'recipeIngredient' => array_values(array_filter(array_map('trim', explode("\n", $post->recipe->ingredients)))),
                'recipeInstructions' => array_map(fn ($step) => ['@type' => 'HowToStep', 'text' => $step], $post->recipe->stepList()),
            ];
        }

        return $common + [
            '@type' => 'Article',
            'headline' => $post->title,
            'mainEntityOfPage' => $post->url(),
            'publisher' => ['@type' => 'Organization', 'name' => config('app.name')],
        ];
    }
}
