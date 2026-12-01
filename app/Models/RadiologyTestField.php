<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'radiology_test_id',
    'radiology_field_id',
])]
class RadiologyTestField extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
        ];
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(RadiologyTest::class, 'radiology_test_id', 'id');
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(RadiologyField::class, 'radiology_field_id', 'id');
    }
}
