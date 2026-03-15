<?php

namespace App\Http\Controllers\Admin;

use App\QueryFilters\Admin\CompanyCategories\CompanyFilter;
use App\QueryFilters\Admin\CompanyCategories\QueryFilter;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use App\Models\CompanyCategory;
use Illuminate\Http\Request;
use App\Models\Company;
use Inertia\Inertia;

class CompanyCategoryController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = CompanyCategory::query();
        $companyCategories = app(Pipeline::class)->send($query)
            ->through([
                QueryFilter::class,
                CompanyFilter::class
            ])->thenReturn()
            ->with('company')
            ->paginate($validated['per_page'] ?? 50);

        $companyCategories->setPath('');
        $companyCategories->appends($request->all());

        $companies = Company::where('is_active', 1)->select('id as value', 'description as label')->get();

        return Inertia::render('admin/CompanyCategory/Browse', [
            'companies' => $companies,
            'companyCategories' => $companyCategories
        ]);
    }
}
