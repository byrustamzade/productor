<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegrationField extends Model
{
    use HasFactory;

    public const TYPES = [
        'default' => 'Default',
        'image' => 'Image',
        'category' => 'Category',
        'brand' => 'Brand',
        'option' => 'Option',
        'gender' => 'Gender',
        'extra' => 'Extra'
    ];

    public const REQUIRED_FIELDS = [
        'code',
        'name',
        'price',
        'barcode',
        'quantity',
        'short_description',
        'long_description',
        'brand'
    ];

    protected $fillable = [
        'key',
        'display_name',
        'type',
        'is_active',
        'api_show',
        'order'
    ];
}
