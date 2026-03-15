<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class SizeFilter
{
    public static function getFilter()
    {
        if(request()->filled('size')){
            return explode(",", request('size'));
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'size_variant.keyword';
    }
}
