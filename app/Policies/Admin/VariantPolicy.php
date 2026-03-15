<?php

namespace App\Policies\Admin;

use App\Models\User;
use App\Models\Variant;
use Illuminate\Auth\Access\HandlesAuthorization;

class VariantPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_variants');
    }

    public function view(User $user, Variant $variant)
    {
        return $user->hasPermission('read_variants');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_variants');
    }

    public function update(User $user, Variant $variant)
    {
        return $user->hasPermission('edit_variants');
    }

    public function delete(User $user, Variant $variant)
    {
        return $user->hasPermission('delete_variants');
    }
}
