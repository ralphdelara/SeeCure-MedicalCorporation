<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'name',
    'price',
])]
class RadiologyPackage extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
        ];
    }

    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(RadiologyTest::class, 'radiology_package_tests', 'radiology_package_id', 'radiology_test_id');
    }
}
