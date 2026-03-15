<?php

namespace App\QueryFilters\Api\Product;

class FamilyCodeFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('family_code')) {
            $builder->where('family_code', request('family_code'));
        }

        return $builder;
    }
}
