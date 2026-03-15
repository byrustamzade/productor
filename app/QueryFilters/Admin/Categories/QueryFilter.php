<?php

namespace App\QueryFilters\Admin\Categories;

class QueryFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        $operator = request('operator');
        if (request()->filled('query')) {

            switch ($operator) {
                case 'contains':
                    return $builder->where(function ($query) {
                        $query->where('name', 'LIKE', '%' . request('query') . '%')
                            ->orWhere('slug', 'LIKE', '%' . request('query') . '%')
                            ->orWhere('display_name', 'LIKE', '%' . request('query') . '%')
                            ->orWhere('slugged_display_name', 'LIKE', '%' . request('query') . '%');
                    });
                case 'start_with':
                    return $builder->where(function ($query) {
                        $query->where('name', 'LIKE', request('query') . '%')
                            ->orWhere('slug', 'LIKE', request('query') . '%')
                            ->orWhere('display_name', 'LIKE', request('query') . '%')
                            ->orWhere('slugged_display_name', 'LIKE', request('query') . '%');
                    });
                case 'end_with':
                    return $builder->where(function ($query) {
                        $query->where('name', 'LIKE', '%' . request('query'))
                            ->orWhere('slug', 'LIKE', '%' . request('query'))
                            ->orWhere('display_name', 'LIKE', '%' . request('query'))
                            ->orWhere('slugged_display_name', 'LIKE', '%' . request('query'));
                    });
                default:
                    return $builder->where(function ($query) {
                        $query->where('name', request('query'))
                            ->orWhere('slug', request('query'))
                            ->orWhere('display_name', request('query'))
                            ->orWhere('slugged_display_name', request('query'));
                    });
            }
        }

        return $builder;
    }
}
