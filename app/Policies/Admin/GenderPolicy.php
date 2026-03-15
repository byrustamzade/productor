<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Gender;
use App\Models\User;

class GenderPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_genders');
    }

    public function view(User $user, Gender $gender)
    {
        return $user->hasPermission('read_genders');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_genders');
    }

    public function update(User $user, Gender $gender)
    {
        return $user->hasPermission('edit_genders');
    }

    public function delete(User $user, Gender $gender)
    {
        return $user->hasPermission('delete_genders');
    }
}
