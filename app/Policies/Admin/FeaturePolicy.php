<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Feature;
use App\Models\User;

class FeaturePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_features');
    }

    public function view(User $user, Feature $feature)
    {
        return $user->hasPermission('read_features');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_features');
    }

    public function update(User $user, Feature $feature)
    {
        return $user->hasPermission('edit_features');
    }

    public function delete(User $user, Feature $feature)
    {
        return $user->hasPermission('delete_features');
    }
}
