<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'original_url',
        'original_url_broken',
        's3_url',
        'thumbnail_url'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
