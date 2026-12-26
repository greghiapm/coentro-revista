<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Support\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    private const CARD = ['author', 'category', 'recipe', 'venue'];

    public function index(Request $request, string $section): View
    {
        $type = PostType::fromPath($section);
        $time = $type === PostType::Recipe ? $request->integer('tempo') : 0;

        $posts = Post::live()->where('type', $type)->with(self::CARD)
            ->when(in_array($time, [30, 60], true), fn (Builder $q) => $q
                ->whereHas('recipe', fn (Builder $r) => $r->whereRaw('prep_minutes + cook_minutes <= ?', [$time])));

        return view('posts.index', [
            'heading' => $type->plural(),
            'intro' => $type->intro(),
            'posts' => $this->paginate($posts),
            'type' => $type,
            'time' => $time,
            'categories' => Category::whereHas('posts', fn ($q) => $q->live()->where('type', $type))->orderBy('name')->get(),
        ]);
    }

    public function category(Category $category): View
    {
        return view('posts.index', [
            'heading' => $category->name,
            'intro' => $category->description,
            'posts' => $this->paginate($category->posts()->live()->with(self::CARD)),
        ]);
    }

    public function tag(Tag $tag): View
    {
        return view('posts.index', [
            'heading' => $tag->name,
            'intro' => 'Tudo o que já publicamos com este assunto.',
            'posts' => $this->paginate($tag->posts()->live()->with(self::CARD)),
        ]);
    }

    public function search(Request $request): View
    {
        $terms = $request->validate(['q' => ['nullable', 'string', 'max:80']])['q'] ?? '';
        $posts = Post::live()->with(self::CARD);

        return view('posts.search', [
            'terms' => $terms,
            'posts' => trim($terms) === '' ? null : $this->paginate($posts->search($terms)),
            'tags' => Tag::whereHas('posts', fn ($q) => $q->live())->orderBy('name')->limit(14)->get(),
        ]);
    }

    public function show(string $section, string $slug): View
    {
        $post = Post::live()
            ->where('type', PostType::fromPath($section))
            ->where('slug', $slug)
            ->with([...self::CARD, 'tags', 'approvedComments'])
            ->firstOrFail();

        Post::withoutTimestamps(fn () => $post->increment('views'));

        $related = Post::live()->whereKeyNot($post->id)->with(self::CARD)
            ->orderByRaw('case when category_id = ? then 0 when type = ? then 1 else 2 end', [$post->category_id, $post->type->value])
            ->latest('published_at')->limit(3)->get();

        return view('posts.show', ['post' => $post, 'related' => $related, 'schema' => Schema::post($post)]);
    }

    private function paginate($query)
    {
        return $query->latest('published_at')->paginate(12)->withQueryString();
    }
}
