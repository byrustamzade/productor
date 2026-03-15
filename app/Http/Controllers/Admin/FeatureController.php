<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Feature\EditRequest;
use App\Http\Requests\Admin\Feature\AddRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;
use Inertia\Inertia;

class FeatureController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $features = Feature::paginate($validated['per_page'] ?? 50);
        $features->setPath('');

        return Inertia::render('admin/Feature/Browse', [
            'features' => $features
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/Feature/Add', []);
    }

    public function store(AddRequest $request)
    {
        $validated = $request->validated();

        Feature::create([
            'key' => $validated['key'],
            'name' => slugify($validated['name']),
            'position' => $validated['position']
        ]);

        getFeatures(true); //Cache new features

        return redirect()->route('features.index')->with([
            'success' => 'Feature created successfully'
        ]);
    }

    public function edit(Feature $feature)
    {
        return Inertia::render('admin/Feature/Edit', [
            'feature' => $feature
        ]);
    }

    public function update(EditRequest $request, Feature $feature)
    {
        $validated = $request->validated();

        $feature->update([
            'key' => $validated['key'],
            'name' => slugify($validated['name']),
            'position' => $validated['position']
        ]);

        getFeatures(true); //Cache new features

        return redirect()->route('features.index')->with([
            'success' => 'Feature updated successfully'
        ]);
    }
}
