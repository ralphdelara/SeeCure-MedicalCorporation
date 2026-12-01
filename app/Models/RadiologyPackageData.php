<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'radiology_id',
    'radiology_package_id',
])]
class RadiologyPackageData extends Model
{
    public $table = 'radiology_package_data';
    public $timestamps = false;

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(RadiologyPackage::class);
    }
}
