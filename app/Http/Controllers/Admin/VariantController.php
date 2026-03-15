<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;
use App\QueryFilters\Admin\Variant\ProcessedFilter;
use App\Http\Requests\Admin\Variant\UpdateRequest;
use App\QueryFilters\Admin\Variant\IsActiveFilter;
use App\QueryFilters\Admin\Variant\FeatureFilter;
use App\QueryFilters\Admin\Variant\QueryFilter;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Http\Request;
use App\Models\Variant;
use Inertia\Inertia;

class VariantController extends Controller
{

    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = Variant::query();

        $variants = app(Pipeline::class)->send($query)
            ->through([
                QueryFilter::class,
                ProcessedFilter::class,
                FeatureFilter::class,
                IsActiveFilter::class,
            ])->thenReturn()
            ->with('feature')
            ->orderBy('id', 'desc')
            ->paginate($validated['per_page'] ?? 50);

        $variants->setPath('');
        $variants->appends($request->all());

        $features = Feature::where('is_active', 1)->select('name as label', 'id as value')->get();

        return Inertia::render('admin/Variant/Browse', [
            'variants' => $variants,
            'features' => $features
        ]);
    }


    public function edit(Variant $variant)
    {
        $variant->load('feature');
        return Inertia::render('admin/Variant/Edit', [
            'variant' => $variant
        ]);
    }

    public function update(UpdateRequest $request, Variant $variant)
    {
        $validated = $request->validated();

        $variant->display_name = $validated['display_name'];
        $variant->slugged_display_name = $validated['slugged_display_name'];
        $variant->is_active = $validated['is_active'];
        $variant->position = $validated['position'];
        $variant->save();

        return redirect()->route('variants.index')->with([
            'success' => 'Variant updated successfully'
        ]);
    }
}
