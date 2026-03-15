<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCompanyCategory extends Model
{
    use HasFactory;

    protected $table = "product_company_categories";
    protected $fillable = [
        'product_id',
        'name'
    ];
}
