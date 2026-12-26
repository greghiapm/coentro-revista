<?php

namespace App\Http\Controllers\Painel;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $status = CommentStatus::tryFrom((string) $request->query('status')) ?? CommentStatus::Pending;

        return view('painel.comments', [
            'status' => $status,
            'comments' => Comment::where('status', $status)->with('post')->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(CommentStatus::class)]]);
        $comment->forceFill($data)->save();

        return back()->with('success', $comment->status === CommentStatus::Approved ? 'Comentário aprovado.' : 'Comentário recusado.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comentário excluído.');
    }
}
