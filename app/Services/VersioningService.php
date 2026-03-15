<?php

namespace App\Services;
use Illuminate\Database\Eloquent\Model;
class VersioningService
{
    public function createVersion(Model $model, array $data): void
    {
        $versionModel = $this->getVersionModel($model);
        $lastVersion = $versionModel::where('company_id', $model->id)->max('version') ?? 0;

        $versionModel::create([
            'company_id' => $model->id,
            'version'    => $lastVersion + 1,
            ...$data,
        ]);
    }

    /**
     * @throws \Exception
     */
    protected function getVersionModel(Model $model): string
    {
        if ($model instanceof \App\Models\Company) {
            return \App\Models\CompanyVersion::class;
        }
        throw new \Exception('Version model not found');
    }
}
