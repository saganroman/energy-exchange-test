<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Services\VersioningService;

class CompanyController extends Controller
{
    public function store(Request $request, VersioningService $versioningService)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:256',
            'edrpou'  => 'required|string|max:10',
            'address' => 'required|string',
        ]);

        $company = Company::where('edrpou', $validated['edrpou'])->first();

        if (!$company) {
            $company = Company::create($validated);
            $versioningService->createVersion($company, $validated);

            return response()->json([
                'status'     => 'created',
                'company_id' => $company->id,
                'version'    => 1,
            ]);
        }

        // Перевірка змін
        if (
            $company->name !== $validated['name'] ||
            $company->address !== $validated['address']
        ) {
            $company->update($validated);
            $lastVersion = $company->versions()->max('version') ?? 0;
            $versioningService->createVersion($company, $validated);

            return response()->json([
                'status'     => 'updated',
                'company_id' => $company->id,
                'version'    => $lastVersion + 1,
            ]);
        }

        return response()->json([
            'status'     => 'duplicate',
            'company_id' => $company->id,
            'version'    => $company->versions()->max('version') ?? 1,
        ]);
    }

    public function versions($edrpou)
    {
        $company = Company::where('edrpou', $edrpou)->firstOrFail();
        $versions = $company->versions()->orderBy('version')->get();

        return response()->json($versions);
    }
}
