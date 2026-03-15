<?php

namespace App\QueryFilters\Admin\Categories;

class ProcessedFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('processed')) {
            $processed = strtolower(request('processed')) === 'yes';
            if ($processed) {
                $builder->where(function ($query) {
                    $query->whereNotNull('display_name')
                        ->whereNotNull('slugged_display_name');
                });
            } else {
                $builder->where(function ($query) {
                    $query->whereNull('display_name')
                        ->whereNull('slugged_display_name');
                });
            }
        }

        return $builder;
    }
}
