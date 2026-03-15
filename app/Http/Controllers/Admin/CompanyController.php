<?php

namespace App\Http\Controllers\Admin;

use App\QueryFilters\Admin\Company\IsActiveFilter;
use App\Http\Requests\Admin\Company\EditRequest;
use App\QueryFilters\Admin\Company\QueryFilter;
use App\Http\Requests\Admin\Company\AddRequest;
use App\Jobs\Rabbitmq\SendProductsJob;
use App\Jobs\Product\UpdateParentJob;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Partner;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = Company::query();

        $companies = app(Pipeline::class)->send($query)
            ->through([
                QueryFilter::class,
                IsActiveFilter::class
            ])->thenReturn()
            ->with('partner')
            ->orderBy('id', 'desc')
            ->paginate($validated['per_page'] ?? 50);

        $companies->setPath('');
        $companies->appends($request->all());

        return Inertia::render('admin/Company/Browse', [
            'companies' => $companies
        ]);
    }

    public function create()
    {
        $partners = Partner::all();
        return Inertia::render('admin/Company/Add', ['partners' => $partners]);
    }

    public function store(AddRequest $request)
    {
        $validated = $request->validated();
        Company::create([
            'partner_id' => $validated['partner'],
            'name' => slugify($validated['name']),
            'username' => slugify($validated['username'] ?? null),
            'password' => Hash::make($validated['password'] ?? null),
            'description' => $validated['description'],
            'stock_limit' => $validated['stock_limit'],
            'is_active' => $validated['is_active'] ?? 0,
            'api_integration' => $validated['api_integration'] ?? 0,
            'price_point_problem' => $validated['price_point_problem'] ?? 0,
            'margin' => $validated['margin'],
            'extra_charge' => $validated['extra_charge'],
        ]);

        return redirect()->route('companies.index')->with([
            'success' => 'Company created successfully'
        ]);
    }

    public function edit(Company $company)
    {
        $partners = Partner::all();
        return Inertia::render('admin/Company/Edit', [
            'company' => $company,
            'partners' => $partners
        ]);
    }

    public function update(EditRequest $request, Company $company)
    {
        $validated = $request->validated();

        $updateData = [
            'partner_id' => $validated['partner'],
            'name' => slugify($validated['name']),
            'username' => slugify($validated['username']),
            'description' => $validated['description'],
            'stock_limit' => $validated['stock_limit'],
            'is_active' => $validated['is_active'] ?? 0,
            'api_integration' => $validated['api_integration'] ?? 0,
            'price_point_problem' => $validated['price_point_problem'] ?? 0,
            'margin' => $validated['margin'],
            'extra_charge' => $validated['extra_charge'],
        ];

        if (array_key_exists('password', $validated)) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $company->update($updateData);

        if (!$validated['is_active']) {
            //Disable company products
            DB::table('products')->where('company_id', $company->id)->update(['is_disabled' => 1]);
        }

        return redirect()->route('companies.index')->with([
            'success' => 'Company updated successfully'
        ]);
    }

    public function sendProductsToRabbit(Company $company)
    {
        SendProductsJob::dispatch($company);

        return redirect()->route('companies.index')
            ->with(['success' => "Products will be send to partner."]);
    }

    public function updateParents(Company $company)
    {
        UpdateParentJob::dispatch($company);

        return redirect()->route('companies.index')
            ->with(['success' => "Products parent will be updated."]);
    }
}
