<?php

namespace App\Http\Controllers\Painel;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $scope = fn () => Post::query()->when(! $user->canReview(), fn ($q) => $q->where('user_id', $user->id));

        return view('painel.dashboard', [
            'queue' => $user->canReview()
                ? Post::where('status', PostStatus::InReview)->with('author')->oldest('updated_at')->get()
                : $user->posts()->where('status', PostStatus::ChangesRequested)->with(['author', 'reviewNotes.user'])->latest('updated_at')->get(),
            'drafts' => $user->posts()->where('status', PostStatus::Draft)->with('author')->latest('updated_at')->limit(5)->get(),
            'mostRead' => $scope()->live()->where('views', '>', 0)->orderByDesc('views')->limit(5)->get(),
            'counts' => [
                'Publicadas' => $scope()->live()->count(),
                'Em revisão' => $scope()->where('status', PostStatus::InReview)->count(),
            ] + ($user->canReview() ? [
                'Comentários à espera' => Comment::where('status', CommentStatus::Pending)->count(),
                'Inscritos na newsletter' => Subscriber::active()->count(),
            ] : ['Leituras' => $scope()->sum('views')]),
        ]);
    }
}
