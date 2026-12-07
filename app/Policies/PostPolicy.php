<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return $post->isPublished() || $this->owns($user, $post) || $user->is_admin;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return $this->owns($user, $post) || $user->is_admin;
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->owns($user, $post) || $user->is_admin;
    }

    public function publish(User $user, Post $post): bool
    {
        return $this->owns($user, $post) || $user->is_admin;
    }

    public function restore(User $user, Post $post): bool
    {
        return $this->owns($user, $post) || $user->is_admin;
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $this->owns($user, $post) || $user->is_admin;
    }

    private function owns(User $user, Post $post): bool
    {
        return $post->user_id === $user->getKey();
    }
}
