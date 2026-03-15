<?php

namespace App\Traits\Elasticsearch;

trait DefaultSearchTrait
{
    private function getDefaultSearchData($search, $filters)
    {
        $fields = ["name", "slug", "brand", "category_slugs", "long_description", "short_description"];
        $searchData = [];
        if (!empty($search)) {
            $fieldsData = [];
            foreach ($fields as $field) {
                $arr = [
                    "match" => [
                        $field => [
                            "query" => $search,
                            "operator" => "and"
                        ]
                    ]
                ];
                $fieldsData[] = $arr;
            }
            $searchData["bool"]["should"] = $fieldsData;
            $searchData["bool"]["minimum_should_match"] = 1;
        }

        if (!empty($filters)) {
            $searchData["bool"]["filter"] = $filters;
        }

        if (empty($searchData)) {
            $fieldsData = [];
            foreach ($fields as $field) {
                if (request()->filled($field)) {
                    $arr = [
                        "match" => [
                            $field => [
                                "query" => "",
                                "operator" => "and"
                            ]
                        ]
                    ];
                    $fieldsData[] = $arr;
                }
            }
            if (!empty($fieldsData)) {
                $searchData["bool"]["should"] = $fieldsData;
                $searchData["bool"]["minimum_should_match"] = 1;
            } else {
                $searchData = [
                    "match_all" => [
                        "boost" => 1.2
                    ]
                ];
            }
        }
        return $searchData;
    }
}
