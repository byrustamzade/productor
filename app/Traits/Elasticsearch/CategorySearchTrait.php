<?php

namespace App\Traits\Elasticsearch;


trait CategorySearchTrait
{
    private function getCategorySearchData($categorySlugs, $filters)
    {
        $searchData["bool"]["must"] = ["match_all" => (object)[]];

        if (empty($filters) && !empty($categorySlugs)) {
            $searchData["bool"]["filter"][] = [
                'terms' => [
                    'category_slugs.keyword' => $categorySlugs
                ]
            ];
        }

        if (!empty($filters)) {
            $searchData["bool"]["filter"] = $filters;
        }

        return $searchData;
    }
}
