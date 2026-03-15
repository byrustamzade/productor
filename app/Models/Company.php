<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\HasApiTokens;

class Company extends Authenticatable
{
    use Authorizable, HasApiTokens, HasFactory, SoftDeletes;

    protected $fillable = [
        'partner_id',
        'name',
        'username',
        'password',
        'description',
        'stock_limit',
        'price_point_problem',
        'is_active',
        'api_integration',
        'margin',
        'extra_charge'
    ];

    protected $hidden = [
        'password'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }
}
