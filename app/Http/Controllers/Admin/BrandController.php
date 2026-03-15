<?php

namespace App\Http\Controllers\Admin;

use App\QueryFilters\Admin\Brand\CompanyFilter;
use App\Http\Requests\Admin\Brand\EditRequest;
use App\Http\Requests\Admin\Brand\AddRequest;
use App\QueryFilters\Admin\Brand\IsActiveFilter;
use App\QueryFilters\Admin\Brand\QueryFilter;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Gender;
use App\Models\Brand;
use Inertia\Inertia;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = Brand::query();

        $brands = app(Pipeline::class)->send($query)
            ->through([
                QueryFilter::class,
                CompanyFilter::class,
                IsActiveFilter::class
            ])->thenReturn()
            ->with(['company', 'gender'])
            ->orderBy('id', 'desc')
            ->paginate($validated['per_page'] ?? 50);

        $brands->setPath('');
        $brands->appends($request->all());

        $companies = Company::where('is_active', 1)->select('id as value', 'description as label')->get();

        return Inertia::render('admin/Brand/Browse', [
            'brands' => $brands,
            'companies' => $companies
        ]);
    }

    public function create()
    {
        $companies = Company::where('is_active', 1)->get();
        $genders = Gender::all();

        return Inertia::render('admin/Brand/Add', [
            'companies' => $companies,
            'genders' => $genders
        ]);
    }

    public function store(AddRequest $request)
    {
        $validated = $request->validated();

        Brand::create([
            'company_id' => $validated['company'],
            'name' => slugify($validated['name']),
            'description' => $validated['description'],
            'is_active' => $validated['is_active'] ?? 0,
            'default_gender' => $validated['default_gender'] ?? null
        ]);

        return redirect()->route('brands.index')->with([
            'success' => 'Brand created successfully'
        ]);
    }

    public function edit(Brand $brand)
    {
        $brand->load('company', 'gender');

        $companies = Company::where('is_active', 1)->get();
        $genders = Gender::all();

        return Inertia::render('admin/Brand/Edit', [
            'brand' => $brand,
            'companies' => $companies,
            'genders' => $genders
        ]);
    }

    public function update(EditRequest $request, Brand $brand)
    {
        $validated = $request->validated();

        $brand->update([
            'company_id' => $validated['company'],
            'name' => slugify($validated['name']),
            'description' => $validated['description'],
            'is_active' => $validated['is_active'] ?? 0,
            'default_gender' => $validated['default_gender'] ?? null
        ]);

        return redirect()->route('brands.index')->with([
            'success' => 'Brand updated successfully'
        ]);
    }
}
