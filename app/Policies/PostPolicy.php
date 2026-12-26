<?php

namespace App\Policies;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return $user->canReview() || $post->user_id === $user->id;
    }

    /** Quem escreve só altera o próprio texto enquanto ele não está na mão da edição. */
    public function update(User $user, Post $post): bool
    {
        return $user->canReview()
            || ($post->user_id === $user->id && in_array($post->status, [PostStatus::Draft, PostStatus::ChangesRequested], true));
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->isAdmin() || ($post->user_id === $user->id && $post->status === PostStatus::Draft);
    }

    public function submit(User $user, Post $post): bool
    {
        return $post->user_id === $user->id && in_array($post->status, [PostStatus::Draft, PostStatus::ChangesRequested], true);
    }

    public function review(User $user, Post $post): bool
    {
        return $user->canReview();
    }
}
