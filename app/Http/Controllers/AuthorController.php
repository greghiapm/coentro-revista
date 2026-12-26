<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        return view('authors.index', [
            'authors' => User::whereHas('posts', fn ($q) => $q->live())
                ->withCount(['posts' => fn ($q) => $q->live()])
                ->orderBy('name')->get(),
        ]);
    }

    public function show(User $author): View
    {
        $posts = $author->posts()->live()->with(['author', 'category', 'recipe', 'venue'])->latest('published_at')->paginate(12);

        abort_if($posts->total() === 0, 404);

        return view('authors.show', compact('author', 'posts'));
    }
}
