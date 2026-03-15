<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class ColorFilter
{
    public static function getFilter()
    {
        if(request()->filled('color')){
            return explode(",", request('color'));
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'color_variant.keyword';
    }
}
