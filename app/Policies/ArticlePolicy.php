<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Article $article): bool
    {
        return $article->published || ! $user->isClient();
    }

    public function create(User $user): bool
    {
        return ! $user->isClient();
    }

    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || (! $user->isClient() && ! $article->published);
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin();
    }
}
