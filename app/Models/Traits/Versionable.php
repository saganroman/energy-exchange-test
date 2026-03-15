<?php

namespace App\Models\Traits;

use App\Models\ModelVersion;

trait Versionable
{
    public static function bootVersionable()
    {
        static::created(function ($model) {
            $model->createVersion();
        });

        static::updated(function ($model) {

            if (!$model->wasChanged($model->versionableFields())) {
                return;
            }

            $model->createVersion();
        });
    }

    public function versions()
    {
        return $this->morphMany(ModelVersion::class, 'versionable');
    }

    public function createVersion()
    {
        $lastVersion = $this->versions()->max('version') ?? 0;

        $this->versions()->create([
            'version' => $lastVersion + 1,
            'data' => $this->only($this->versionableFields())
        ]);
    }

    protected function versionableFields()
    {
        return $this->versionable ?? [];
    }
}
