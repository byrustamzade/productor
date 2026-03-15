<?php

namespace App\QueryFilters\Admin\Product;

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
            $builder->where('brand_id', request('brand'));
        }

        return $builder;
    }
}
