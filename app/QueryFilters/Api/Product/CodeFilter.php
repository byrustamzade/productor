<?php

namespace App\QueryFilters\Api\Product;

class CodeFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('code')) {
            $builder->where('code', request('code'));
        }

        return $builder;
    }
}
