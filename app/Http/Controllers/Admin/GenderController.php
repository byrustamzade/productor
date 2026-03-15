<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Gender\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gender;
use Inertia\Inertia;

class GenderController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $genders = Gender::paginate($validated['per_page'] ?? 50);
        $genders->setPath('');

        return Inertia::render('admin/Gender/Browse', [
            'genders' => $genders
        ]);
    }

    public function edit(Gender $gender)
    {
        return Inertia::render('admin/Gender/Edit', [
            'gender' => $gender
        ]);
    }

    public function update(UpdateRequest $request, Gender $gender)
    {
        $validated = $request->validated();

        $gender->display_name = $validated['display_name'];
        $gender->slugged_display_name = $validated['slugged_display_name'];
        $gender->is_active = $validated['is_active'];
        $gender->save();

        return redirect()->route('genders.index')->with([
            'success' => 'Gender updated successfully'
        ]);
    }
}
