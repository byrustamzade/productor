<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Integration extends Model
{
    use HasFactory;

    public static $parameters = [
        'code' => null,
        'name' => null,
        'size' => null,
        'color' => null,
        'price' => null,
        'images' => null,
        'barcode' => null,
        'product' => null,
        'products' => null,
        'quantity' => null,
        'variants' => null,
        'categories' => null,
        'description' => null,
        'multi_product' => null,
        'discount_price' => null
    ];

    //TODO STOCK UPDATE TIME ETMEK DB-de
    public const UPDATE_TIME = [
        'every_fifteen_minutes' => 'Every 15 minutes',
        'every_30_minutes' => 'Every 30 minutes',
        'every_hour' => 'Every hour',
        'every_2_hour' => 'Every 2 hour',
        'every_3_hour' => 'Every 3 hour',
        'every_6_hour' => 'Every 6 hour',
        'every_day' => 'Every day',
        'every_hour_at_forty' => 'Every hour at 40',
        'every_hour_at_twenty' => 'Every hour at 20',
    ];

    protected $fillable = [
        'company_id',
        'image_base_url',
        'links',
        'documents',
        'settings',
        'is_active',
        'validated',
        'username',
        'password',
        'login_type',
        'token',
        'multi_page',
        'options',
        'type',
        'stock_update_time',
        'last_updated_at'
    ];

    protected $hidden = [
        'password'
    ];

    protected $appends = [
        'urls',
        'parameters',
        'files',
        'last_updated',
        'is_old'
    ];

    protected $table = "integrations";

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    //Attributes
    public function getUrlsAttribute()
    {
        return json_decode($this->links, true);
    }

    public function getFilesAttribute()
    {
        return is_string($this->documents) ? json_decode($this->documents, true) : $this->documents;
    }

    public function getParametersAttribute()
    {
        return json_decode($this->settings, true);
    }

    public function getLastUpdatedAttribute()
    {
        return $this->last_updated_at ? date('H:i:s d-m-Y', strtotime($this->last_updated_at)) : null;
    }

    public function getIsOldAttribute()
    {
        return $this->last_updated_at && $this->last_updated_at >= Carbon::now()->subDay();
    }

    public function createLog($message, $userid = null)
    {
        IntegrationLog::create([
            'integration_id' => $this->id,
            'user_id' => user()->id ?? $userid,
            'message' => $message
        ]);
    }
}
