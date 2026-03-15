<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyRequest;
use App\Http\Resources\CompanyVersionResource;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function store(CompanyRequest $request)
    {
        $data = $request->validated();
        $company = Company::where('edrpou', $data['edrpou'])->first();

        if (!$company) {
            $company = Company::create($data);

            return response()->json([
                'status' => 'created',
                'company_id' => $company->id,
                'version' => 1
            ]);
        }

        $company->fill($data);

        if (!$company->isDirty(['name', 'address'])) {
            return response()->json([
                'status' => 'duplicate',
                'company_id' => $company->id,
                'version' => $company->versions()->max('version')
            ]);
        }

        $company->save();

        return response()->json([
            'status' => 'updated',
            'company_id' => $company->id,
            'version' => $company->versions()->max('version')
        ]);
    }

    public function versions($edrpou)
    {
        $company = Company::where('edrpou', $edrpou)->firstOrFail();
        $versions = $company->versions()->orderBy('version')->get();

        return CompanyVersionResource::collection($versions);
    }
}
