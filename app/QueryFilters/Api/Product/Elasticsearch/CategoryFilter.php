<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

class CategoryFilter
{
    public static function getKeyWord(): string
    {
        return 'category_slugs.keyword';
    }
}
