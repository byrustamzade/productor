<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class PriceFilter
{
    public static function getFilter()
    {
        if(request()->filled('price_from') || request()->filled('price_to')){
            $price_from = request('price_from') ?: 0;
            $price_to = request()->filled('price_to') ? request('price_to') : null;
            $array['gte'] = $price_from;
            $array['lte'] = $price_to;
            return $array;
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'price';
    }
}
