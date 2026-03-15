<?php

namespace App\Models;

use App\Models\Traits\Versionable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Company extends Model
{
    use Versionable;

    protected $fillable = ['name', 'edrpou', 'address'];
    protected $versionable = ['name', 'edrpou', 'address'];

    public function versions(): MorphMany
    {
        return $this->morphMany(ModelVersion::class, 'versionable');
    }
}
