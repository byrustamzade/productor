<?php

namespace App\QueryFilters\Api\Product;

use App\Models\Company;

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
            $company = Company::where('name', request('company'))
                ->orWhere('description', request('company'))
                ->first();

            $builder->where('company_id', optional($company)->id);
        }

        return $builder;
    }
}
