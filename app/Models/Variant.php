<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'feature_id',
        'name',
        'display_name',
        'slugged_display_name',
        'slug',
        'position',
        'is_active',
    ];

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
}
