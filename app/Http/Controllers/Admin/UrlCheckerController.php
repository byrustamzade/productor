<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Integration\UrlInspectionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UrlCheckerController extends Controller
{
    private UrlInspectionService $urlInspectionService;

    public function __construct(UrlInspectionService $urlInspectionService)
    {
        $this->urlInspectionService = $urlInspectionService;
    }

    public function index()
    {
        return Inertia::render('admin/UrlChecker/Browse');
    }

    public function checkUrl(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url'
        ]);

        $data = collect($this->urlInspectionService->inspect($validated['url']));

        return Inertia::render('admin/UrlChecker/Browse', ['response' => $data]);
    }
}
