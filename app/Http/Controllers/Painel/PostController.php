<?php

namespace App\Http\Controllers\Painel;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Support\Schema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = PostStatus::tryFrom((string) $request->query('status'));

        return view('painel.posts.index', [
            'status' => $status,
            'posts' => Post::with(['author', 'category'])
                ->when(! $user->canReview(), fn ($q) => $q->where('user_id', $user->id))
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($request->filled('q'), fn ($q) => $q->search((string) $request->string('q')->limit(80, '')))
                ->latest('updated_at')->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new Post(['type' => PostType::tryFrom((string) $request->query('tipo')) ?? PostType::Recipe, 'dish' => 'moqueca', 'cloth' => 'verde']));
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = $this->save($request, (new Post)->forceFill(['user_id' => $request->user()->id]));

        return $this->afterSave($request, $post, 'Rascunho salvo.');
    }

    public function edit(Post $post): View|RedirectResponse
    {
        Gate::authorize('view', $post);

        // Enquanto a edição revisa, quem escreveu só acompanha pela prévia.
        if (Gate::denies('update', $post)) {
            return redirect()->route('painel.posts.preview', $post);
        }

        return $this->form($post->load(['tags', 'recipe', 'venue', 'reviewNotes.user', 'author']));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        return $this->afterSave($request, $this->save($request, $post), 'Alterações salvas.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        if ($post->photo) {
            Storage::disk('public')->delete($post->photo);
        }
        $post->delete();

        return redirect()->route('painel.posts.index')->with('success', "“{$post->title}” foi excluída.");
    }

    public function preview(Post $post): View
    {
        Gate::authorize('view', $post);

        $post->load(['author', 'category', 'recipe', 'venue', 'tags', 'approvedComments', 'reviewNotes.user']);

        return view('posts.show', ['post' => $post, 'related' => collect(), 'schema' => Schema::post($post), 'preview' => true]);
    }

    private function form(Post $post): View
    {
        return view('painel.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'notes' => $post->exists ? $post->reviewNotes : collect(),
        ]);
    }

    private function save(PostRequest $request, Post $post): Post
    {
        $data = $request->validated();
        $oldPhoto = $post->photo;

        if ($request->hasFile('photo')) {
            $post->photo = $request->file('photo')->store('capas', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $post->photo = null;
        }

        DB::transaction(function () use ($post, $data) {
            $post->fill(Arr::except($data, ['tags', 'photo', 'remove_photo', 'recipe', 'venue']))->save();
            $post->tags()->sync(Tag::idsFromText($data['tags'] ?? ''));

            $post->type === PostType::Recipe ? $post->recipe()->updateOrCreate([], $data['recipe']) : $post->recipe()->delete();
            $post->type === PostType::Venue ? $post->venue()->updateOrCreate([], $data['venue']) : $post->venue()->delete();

            $post->refreshSearchIndex();
        });

        if ($oldPhoto && $oldPhoto !== $post->photo) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return $post;
    }

    private function afterSave(Request $request, Post $post, string $message): RedirectResponse
    {
        return match ($request->input('next')) {
            'preview' => redirect()->route('painel.posts.preview', $post),
            default => redirect()->route('painel.posts.edit', $post)->with('success', $message),
        };
    }
}
