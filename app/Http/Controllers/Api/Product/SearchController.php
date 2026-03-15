<?php

namespace App\Http\Controllers\Api\Product;

use App\Traits\Elasticsearch\GeneralTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    use GeneralTrait;

    private $searchKeys = [
        'query', 'gender', 'category', 'brand', 'price_from', 'price_to',
        'best-seller', 'latest'
    ];

    public function searchProducts(Request $request)
    {
        $validated = $request->validate([
            'search_type' => 'required|in:default,category,latest,bestseller'
        ]);
        $searchType = $validated['search_type'];

        $features = getFeatures();
        $this->searchKeys = array_merge($this->searchKeys, $features->pluck('key')->toArray());
        $searchData = [];

        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['query', 'brand'], true)) {
                $searchData[$key] = $value;
            } else if (in_array($key, $this->searchKeys, true)) {
                $searchData[$key] = explode(',', $value);
            }
        }

        if (empty($searchData)) {
            return response()->json([]);
        }

        return response()->json($this->getProducts($searchType, $searchData));
    }
}
