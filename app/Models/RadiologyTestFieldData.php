<?php

namespace App\Models;

use App\Traits\CorrectTimezone;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $radiology_id
 * @property string $radiology_test_data_id
 * @property int $radiology_field_id
 * @property string|null $value
 * @property string $created_by
 * @property string|null $last_modified_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User $createdBy
 * @property-read RadiologyTestField $field
 * @property-read Radiology $radiology
 * @property-read User|null $lastModifiedBy
 * @property-read RadiologyTestData $testData
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereRadiologyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereRadiologyTestDataId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereRadiologyTestFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereLastModifiedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereRadiologyFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestFieldData whereOrderNo($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'radiology_id',
    'radiology_test_data_id',
    'radiology_field_id',
    'value',
    'created_by',
    'last_modified_by',
])]
class RadiologyTestFieldData extends Model
{
    use CorrectTimezone;

    public $table = 'radiology_test_field_data';

    protected function casts(): array
    {
        return [
            'value'      => 'encrypted',
            'created_at' => 'date:M d, Y h:i a',
            'updated_at' => 'date:M d, Y h:i a',
        ];
    }

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class, 'radiology_id', 'id');
    }

    public function testData(): BelongsTo
    {
        return $this->belongsTo(RadiologyTestData::class, 'radiology_test_data_id', 'id');
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(RadiologyField::class, 'radiology_field_id', 'id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function lastModifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_modified_by', 'id');
    }
}
