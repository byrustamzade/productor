<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class GenderFilter
{
    public static function getFilter()
    {
        if (request()->filled('gender')) {
            return explode(",", request('gender'));
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'genders.keyword';
    }
}
