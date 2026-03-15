<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $productTotals = collect();

        $totalProductsByCompany = DB::table('products')
            ->selectRaw('company_id, count(*) as total')
            ->selectRaw("sum(case when approved = 1 then 1 end) as total_approved")
            ->selectRaw("(count(*) - sum(case when approved = 1 then 1 end)) as total_unapproved")
            ->whereNull('products.deleted_at')
            ->groupBy('company_id')
            ->get();

        $companies = Company::all();

        $companyProducts = [];
        $companyProducts['line_chart'] = [];
        $companyProducts['pie_chart'] = [];
        foreach ($totalProductsByCompany as $companyProduct) {
            $company = $companies->where('id', $companyProduct->company_id)->first();
            $companyProducts['line_chart'][$company->description] = $companyProduct->total;
            $companyProducts['pie_chart'][] = [
                'company' => $company->description,
                'chart_data' => [
                    'Products' => $companyProduct->total,
                    'Approved products' => $companyProduct->total_approved,
                    'Unapproved products' => $companyProduct->total_unapproved
                ]
            ];
        }

        return Inertia::render('admin/Dashboard/Browse', [
            'product_totals' => $productTotals,
            'product_totals_by_company' => $companyProducts
        ]);
    }
}
