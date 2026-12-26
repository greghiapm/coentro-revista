<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $live = fn ($q) => $q->live();

        return response()->view('seo.sitemap', [
            'pages' => [route('home'), route('authors.index'), ...array_map(fn (PostType $t) => route('posts.index', $t->path()), PostType::cases())],
            'posts' => Post::live()->latest('published_at')->get(['id', 'type', 'slug', 'updated_at']),
            'categories' => Category::whereHas('posts', $live)->get(),
            'authors' => User::whereHas('posts', $live)->get(),
        ])->header('Content-Type', 'application/xml');
    }

    public function feed(): Response
    {
        return response()->view('seo.feed', [
            'posts' => Post::live()->with('author')->latest('published_at')->limit(20)->get(),
        ])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /painel\nDisallow: /busca\n\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain');
    }
}
