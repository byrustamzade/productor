<?php

namespace App\QueryFilters\Api\Product;

use App\Models\Brand;

class BrandFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('brand')) {
            $brand = Brand::where('name', request('brand'))
                ->orWhere('description', request('brand'))
                ->first();

            $builder->where('company_id', optional($brand)->id);
        }

        return $builder;
    }
}
