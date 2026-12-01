<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $radiology_package_id
 * @property int $radiology_test_id
 * @property-read \App\Models\RadiologyPackage $package
 * @property-read \App\Models\RadiologyTest $test
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyPackageTest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyPackageTest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyPackageTest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyPackageTest whereRadiologyPackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyPackageTest whereRadiologyTestId($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'radiology_package_id',
    'radiology_test_id',
])]
class RadiologyPackageTest extends Model
{
    public $timestamps = false;

    public function package(): BelongsTo
    {
        return $this->belongsTo(RadiologyPackage::class, 'radiology_package_id', 'id');
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(RadiologyTest::class, 'radiology_test_id', 'id');
    }
}
