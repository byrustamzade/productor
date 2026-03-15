<?php

namespace App\Traits\Elasticsearch;

trait LatestSearchTrait
{
    public function getLatestSearchData($filters)
    {
        $searchData["bool"]["should"][] = [
            "match_all" => (object)[]
        ];

        if (!empty($filters)) {
            $searchData["bool"]["filter"] = $filters;
        }

        return $searchData;
    }
}
