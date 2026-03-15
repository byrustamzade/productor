<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Laravel\Passport\HasApiTokens;

class Partner extends Authenticatable
{
    use Authorizable, HasApiTokens, HasFactory;

    protected $fillable = [
        'username',
        'name',
        'is_active',
        'password'
    ];

    protected $hidden = [
        'password'
    ];
}
