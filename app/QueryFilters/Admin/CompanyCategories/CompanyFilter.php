<?php

namespace App\QueryFilters\Admin\CompanyCategories;

class CompanyFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('company')) {
            $builder->where('company_id', request('company'));
        }

        return $builder;
    }
}
