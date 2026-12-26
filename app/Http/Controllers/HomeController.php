<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latest = fn (PostType $type, int $limit) => Post::live()
            ->where('type', $type)
            ->with(['author', 'category', 'recipe', 'venue'])
            ->latest('published_at')
            ->limit($limit)
            ->get();

        return view('home', [
            'table' => Post::live()->where('type', PostType::Recipe)->latest('published_at')->limit(5)->get(),
            'story' => $latest(PostType::Story, 3),
            'recipes' => $latest(PostType::Recipe, 6),
            'venues' => $latest(PostType::Venue, 3),
            'authors' => User::whereHas('posts', fn ($q) => $q->live())->orderBy('name')->limit(6)->get(),
        ]);
    }
}
