<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function create(User $user): bool
    {
        // Admin и creator могут создавать посты
        return $user->hasAnyRole(['admin', 'creator']);
    }

    public function update(User $user, Post $post): bool
    {
        // Admin может редактировать любые посты
        if ($user->hasRole('admin')) {
            return true;
        }

        // Creator может редактировать только свои посты
        if ($user->hasRole('creator')) {
            return $user->id === $post->user_id;
        }

        return false;
    }

    public function delete(User $user, Post $post): bool
    {
        // Admin может удалять любые посты
        if ($user->hasRole('admin')) {
            return true;
        }

        // Creator может удалять только свои посты
        if ($user->hasRole('creator')) {
            return $user->id === $post->user_id;
        }

        return false;
    }

    public function viewAny(User $user)
    {
        return true; // Все авторизованные пользователи могут видеть список постов
    }

    public function view(User $user, Post $post)
    {
        return true; // Все авторизованные пользователи могут просматривать посты
    }
}
