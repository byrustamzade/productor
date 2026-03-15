<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Integration;
use App\Models\User;

class IntegrationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_integrations');
    }

    public function view(User $user, Integration $integration)
    {
        return $user->hasPermission('read_integrations');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_integrations');
    }

    public function update(User $user, Integration $integration)
    {
        return $user->hasPermission('edit_integrations');
    }

    public function delete(User $user, Integration $integration)
    {
        return $user->hasPermission('delete_integrations');
    }
}
