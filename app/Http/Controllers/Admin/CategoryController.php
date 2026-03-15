<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;
use App\QueryFilters\Admin\Categories\ProcessedFilter;
use App\QueryFilters\Admin\Categories\IsActiveFilter;
use App\Http\Requests\Admin\Category\UpdateRequest;
use App\QueryFilters\Admin\Categories\QueryFilter;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Http\Request;
use App\Models\Category;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = Category::query();

        $categories = app(Pipeline::class)->send($query)
            ->through([
                QueryFilter::class,
                IsActiveFilter::class,
                ProcessedFilter::class
            ])->thenReturn()
            ->paginate($validated['per_page'] ?? 50);

        $categories->setPath('');
        $categories->appends($request->all());

        return Inertia::render('admin/Category/Browse', [
            'categories' => $categories
        ]);
    }

    public function edit(Category $category)
    {
        return Inertia::render('admin/Category/Edit', [
            'category' => $category
        ]);
    }

    public function update(UpdateRequest $request, Category $category)
    {
        $validated = $request->validated();

        $category->display_name = $validated['display_name'];
        $category->slugged_display_name = $validated['slugged_display_name'];
        $category->is_active = $validated['is_active'];
        $category->position = $validated['position'];
        $category->save();

        return redirect()->route('categories.index')->with([
            'success' => 'Category updated successfully'
        ]);
    }
}
