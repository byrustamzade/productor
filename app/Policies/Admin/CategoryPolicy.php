<?php

namespace App\Policies\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_categories');
    }

    public function view(User $user, Category $category)
    {
        return $user->hasPermission('read_categories');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_categories');
    }

    public function update(User $user, Category $category)
    {
        return $user->hasPermission('edit_categories');
    }

    public function delete(User $user, Category $category)
    {
        return $user->hasPermission('delete_categories');
    }
}
