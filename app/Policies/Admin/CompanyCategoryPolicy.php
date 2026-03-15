<?php

namespace App\Policies\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\CompanyCategory;
use App\Models\User;

class CompanyCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('browse_company-categories');
    }

    public function view(User $user, CompanyCategory $companyCategory)
    {
        return $user->hasPermission('read_company-categories');
    }

    public function create(User $user)
    {
        return $user->hasPermission('add_company-categories');
    }

    public function update(User $user, CompanyCategory $companyCategory)
    {
        return $user->hasPermission('edit_company-categories');
    }

    public function delete(User $user, CompanyCategory $companyCategory)
    {
        return $user->hasPermission('delete_company-categories');
    }
}
