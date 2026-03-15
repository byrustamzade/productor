<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Product\Product;
use App\Models\User;

class ProductPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_products');
    }

    public function view(User $user, Product $product)
    {
        return $user->hasPermission('read_products');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_products');
    }

    public function update(User $user, Product $product)
    {
        return $user->hasPermission('edit_products');
    }

    public function delete(User $user, Product $product)
    {
        return $user->hasPermission('delete_products');
    }
}
