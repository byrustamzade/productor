<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use ElasticScoutDriverPlus\Searchable;
use App\Models\Category;
use App\Models\Variant;
use App\Models\Company;
use App\Models\Partner;
use App\Models\Gender;
use App\Models\Image;
use App\Models\Brand;

class Product extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'partner_id',
        'company_id',
        'brand_id',
        'parent_id',
        'name',
        'slug',
        'discount_price',
        'price',
        'quantity',
        'code',
        'barcode',
        'short_description',
        'long_description',
        'extra',
        'approved',
        'is_disabled',
        'position',
        'update_hash',
        'send_to_partner',
        'disabled_at'
    ];

    protected $appends = [
        'extra_data'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function gender()
    {
        return $this->hasOneThrough(Gender::class,
            ProductGender::class,
            'product_id',
            'id',
            'id',
            'gender_id');
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, 'product_images', 'product_id', 'image_id')
            ->withPivot('main');
    }

    public function variants()
    {
        return $this->hasManyThrough(Variant::class,
            ProductVariant::class,
            'product_id',
            'id',
            'id',
            'variant_id');
    }

    public function category()
    {
        return $this->hasOneThrough(
            Category::class,
            ProductCategory::class,
            'product_id',
            'id',
            'id',
            'category_id');
    }

    public function childProducts()
    {
        return $this->hasMany(__CLASS__, 'parent_id', 'id');
    }

    public function parentProduct()
    {
        return $this->hasOne(__CLASS__, 'id', 'parent_id');
    }

    public function familyProducts()
    {
        return $this->hasMany(__CLASS__,
            'code',
            'code')->whereNull('parent_id');
    }

    public function getCreatedAtAttribute($date)
    {
        return date('H:i:s d-m-Y', strtotime($date));
    }

    public function getUpdatedAtAttribute($date)
    {
        return date('H:i:s d-m-Y', strtotime($date));
    }

    public function getTotalQuantityAttribute()
    {
        return ($this->quantity ?? 0) + ($this->childProducts()->sum('quantity') ?? 0);
    }

    public function getExtraDataAttribute()
    {
        return is_string($this->extra) ? json_decode($this->extra, true) : [];
    }

    public function shouldBeSearchable()
    {
        $limit = $this->company->stock_limit ?? 0;
        $searchable = $this->parent_id === null && $this->approved === 1 && $this->total_quantity - $limit > 0 && $this->price > 0;

        if (!$searchable) {
            $this->unsearchable(); //To delete from elastic if exists
        }

        return $searchable;
    }

    public function toSearchableArray()
    {
        //Upload data to elasticsearch
        $features = getFeatures();

        $data = [];

        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['slug'] = $this->slug;
        $data['position'] = $this->position;
        $data['long_description'] = $this->long_description;
        $data['short_description'] = $this->short_description;
        $data['code'] = $this->code;
        $data['price'] = $this->discount_price !== 0 && $this->discount_price < $this->price ? $this->discount_price : $this->price;
        $data['brand'] = $this->brand->name;
        $data['category_slugs'] = explode(' >> ', $this->category->slugged_display_name);
        $data['categories'] = explode(' >> ', $this->category->display_name);
        $data['quantity'] = $this->quantity;

        foreach ($this->variants as $variant) {
            if (!array_key_exists($variant->feature->key, $data) || !in_array($variant->slug, $data[$variant->feature->key], true)) {
                $data[$variant->feature->key][] = $variant->slugged_display_name;
            }
        }

        foreach ($this->childProducts()->where('approved', 1)->get() as $childProduct) {
            if (!empty($childProduct->variants) && !$childProduct->variants->isEmpty()) {
                foreach ($childProduct->variants as $variant) {
                    if (!array_key_exists($variant->feature->key, $data) || !in_array($variant->slug, $data[$variant->feature->key], true)) {
                        $data[$variant->feature->key][] = $variant->slugged_display_name;
                    }
                }
            }
        }

        foreach ($features as $feature) {
            if (!array_key_exists($feature->key, $data)) {
                $data[$feature->key] = [];
            }
        }

        $data['gender'] = $this->gender ? $this->gender->slugged_display_name : null;
        $data['company'] = $this->company->name;
        $data['company_id'] = $this->company->id;

        return $data;
    }
}
