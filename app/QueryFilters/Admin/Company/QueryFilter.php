<?php

namespace App\QueryFilters\Admin\Company;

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
                            ->orWhere('description', 'LIKE', '%' . request('query') . '%');
                    });
                case 'start_with':
                    return $builder->where(function ($query) {
                        $query->where('name', 'LIKE', request('query') . '%')
                            ->orWhere('description', 'LIKE', request('query') . '%');
                    });
                case 'end_with':
                    return $builder->where(function ($query) {
                        $query->where('name', 'LIKE', '%' . request('query'))
                            ->orWhere('description', 'LIKE', '%' . request('query'));
                    });
                default:
                    return $builder->where(function ($query) {
                        $query->where('name', request('query'))
                            ->orWhere('description', request('query'));
                    });
            }
        }

        return $builder;
    }
}
