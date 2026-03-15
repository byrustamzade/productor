<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductFamily extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'company_id',
        'brand_id',
        'name',
        'code',
        'family_id',
        'parent_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
