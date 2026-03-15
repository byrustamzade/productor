<?php

namespace App\QueryFilters\Api\Product\Elasticsearch;

use Brendfoni\Order\Models\OrderProduct;
use Illuminate\Support\Facades\DB;

class BestSellerFilter
{
    public static function getFilter()
    {
        if (request('option') === "best-sellers") {
            return self::getBestSellerIds() ?? [];
        }
        return null;
    }

    public static function getKeyWord(): string
    {
        return 'id';
    }

    private static function getBestSellerIds()
    {
        $bestSellerIds = OrderProduct::with([
            'product.parentProduct' => function ($query) {
                return $query->forCustomer();
            }
        ])
            ->select(['product_id', DB::raw('count(product_id) as total')])
            ->whereHas('product')
            ->groupBy('product_id')
            ->orderBy('total', 'desc')
            ->get()
            ->map(function ($orderProduct) {
                return $orderProduct->product = $orderProduct->product->parentProduct ?? $orderProduct->product;
            })
            ->unique()
            ->pluck('id');
        return $bestSellerIds->filter(function ($value) {
            return !is_null($value);
        });
    }
}
