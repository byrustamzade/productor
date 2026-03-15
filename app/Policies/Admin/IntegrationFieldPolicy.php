<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\IntegrationField;
use App\Models\User;

class IntegrationFieldPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_integration-fields');
    }

    public function view(User $user, IntegrationField $integrationField)
    {
        return $user->hasPermission('read_integration-fields');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_integration-fields');
    }

    public function update(User $user, IntegrationField $integrationField)
    {
        return $user->hasPermission('edit_integration-fields');
    }

    public function delete(User $user, IntegrationField $integrationField)
    {
        return $user->hasPermission('delete_integration-fields');
    }
}
