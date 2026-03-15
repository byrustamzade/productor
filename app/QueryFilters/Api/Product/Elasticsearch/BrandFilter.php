<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class BrandFilter
{
    public static function getFilter()
    {
        if (request()->filled('brand')) {
            return explode(",", request('brand'));
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'brand_variant.keyword';
    }
}
