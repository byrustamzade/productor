<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Partner\EditRequest;
use App\Http\Requests\Admin\Partner\AddRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use Inertia\Inertia;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $partners = Partner::whereNotNull('id')
            ->paginate($validated['per_page'] ?? 50);
        $partners->setPath('');

        return Inertia::render('admin/Partner/Browse', [
            'partners' => $partners
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/Partner/Add');
    }

    public function store(AddRequest $request)
    {
        $validated = $request->validated();
        Partner::create([
            'username' => strtolower($validated['username']),
            'name' => $validated['name'],
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? 0
        ]);

        return redirect()->route('partners.index')->with([
            'success' => 'Partner created successfully'
        ]);
    }

    public function edit(Partner $partner)
    {
        return Inertia::render('admin/Partner/Edit', [
            'partner' => $partner
        ]);
    }

    public function update(EditRequest $request, Partner $partner)
    {
        $validated = $request->validated();

        $updateData = [
            'username' => strtolower($validated['username']),
            'name' => $validated['name'],
            'is_active' => $validated['is_active'] ?? 0
        ];

        if (array_key_exists('password', $validated)) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $partner->update($updateData);

        return redirect()->route('partners.index')->with([
            'success' => 'Partner updated successfully'
        ]);
    }
}
