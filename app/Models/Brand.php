<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'is_active',
        'default_gender'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class, 'default_gender');
    }
}
