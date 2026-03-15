<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\IntegrationsField\EditRequest;
use App\Http\Requests\Admin\IntegrationsField\AddRequest;
use App\Http\Controllers\Controller;
use App\Models\IntegrationField;
use Illuminate\Http\Request;
use Inertia\Inertia;

class IntegrationFieldController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $integrationFields = IntegrationField::orderBy('order')
            ->paginate($validated['per_page'] ?? 50);
        $integrationFields->setPath('');

        return Inertia::render('admin/IntegrationField/Browse', [
            'integrationFields' => $integrationFields
        ]);
    }

    public function create()
    {
        $types = IntegrationField::TYPES;
        return Inertia::render('admin/IntegrationField/Add', [
            'types' => $types
        ]);
    }

    public function store(AddRequest $request)
    {
        $validated = $request->validated();
        IntegrationField::create([
            'key' => strtolower($validated['key']),
            'type' => $validated['type'],
            'display_name' => $validated['display_name'],
            'is_active' => $validated['is_active'] ?? 0,
            'api_show' => $validated['api_show'] ?? 0,
            'order' => $validated['order']
        ]);

        return redirect()->route('integration-fields.index')->with([
            'success' => 'Field created successfully'
        ]);
    }

    public function edit(IntegrationField $integrationField)
    {
        $types = IntegrationField::TYPES;
        return Inertia::render('admin/IntegrationField/Edit', [
            'types' => $types,
            'integrationField' => $integrationField
        ]);
    }

    public function update(EditRequest $request, IntegrationField $integrationField)
    {
        $validated = $request->validated();

        $integrationField->update([
            'key' => strtolower($validated['key']),
            'type' => $validated['type'],
            'display_name' => $validated['display_name'],
            'is_active' => $validated['is_active'] ?? 0,
            'api_show' => $validated['api_show'] ?? 0,
            'order' => $validated['order']
        ]);

        return redirect()->route('integration-fields.index')->with([
            'success' => 'Field updated successfully'
        ]);
    }

    public function destroy($id)
    {
        //
    }
}
