<?php

namespace App\Http\Controllers\Painel;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

/** Caminho da matéria: rascunho, revisão, ajustes e publicação. */
class ReviewController extends Controller
{
    public function submit(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('submit', $post);

        return $this->move($request, $post, PostStatus::InReview, 'Enviada para revisão. A edição responde por aqui.', to: 'painel.posts.preview');
    }

    public function requestChanges(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('review', $post);
        abort_unless($post->status === PostStatus::InReview, 409);
        $request->validate(['note' => ['required', 'string', 'max:2000']], [], ['note' => 'recado']);

        return $this->move($request, $post, PostStatus::ChangesRequested, 'Ajustes pedidos. O recado já está com quem escreveu.');
    }

    public function publish(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('review', $post);
        abort_if($post->status === PostStatus::Published, 409);
        $data = $request->validate(['published_at' => ['nullable', 'date']], [], ['published_at' => 'data de publicação']);

        // O campo vem no horário de Brasília; o banco guarda em UTC.
        $post->published_at = isset($data['published_at'])
            ? Carbon::parse($data['published_at'], 'America/Sao_Paulo')->utc()
            : now();

        return $this->move($request, $post, PostStatus::Published, $post->published_at->isFuture() ? 'Publicação agendada.' : 'Publicada.');
    }

    public function unpublish(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('review', $post);
        abort_unless($post->status === PostStatus::Published, 409);
        $post->published_at = null;

        return $this->move($request, $post, PostStatus::Draft, 'Tirada do ar. Ela voltou para rascunho.');
    }

    private function move(Request $request, Post $post, PostStatus $status, string $message, string $to = 'painel.posts.edit'): RedirectResponse
    {
        $post->forceFill(['status' => $status])->save();
        $post->reviewNotes()->create([
            'user_id' => $request->user()->id,
            'status' => $status,
            'body' => $request->string('note')->trim()->limit(2000, '')->value() ?: null,
        ]);

        return redirect()->route($to, $post)->with('success', $message);
    }
}
