<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\User;

class UrlCheckerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_url-checker');
    }

    public function view(User $user)
    {
        return $user->hasPermission('read_url-checker');
    }
}
