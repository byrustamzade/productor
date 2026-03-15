<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'integration_id',
        'user_id',
        'message'
    ];

    public function getCreatedAtAttribute($date)
    {
        return date('H:i:s d-m-Y', strtotime($date));
    }

    public function userable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function integration()
    {
        return $this->belongsTo(Integration::class, 'integration_id');
    }
}
