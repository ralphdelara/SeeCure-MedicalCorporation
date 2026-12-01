<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

#[Fillable([
    'name',
    'price',
    'radiology_type_id',
])]
class RadiologyTest extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
        ];
    }

    public function package(): HasOneThrough
    {
        return $this->hasOneThrough(
            RadiologyPackage::class,
            RadiologyPackageTest::class,
            'radiology_test_id',
            'id',
            'id',
            'radiology_package_id',
        );
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(RadiologyType::class, 'radiology_type_id', 'id');
    }

    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(RadiologyField::class, 'radiology_test_fields', 'radiology_test_id', 'radiology_field_id');
    }
}
