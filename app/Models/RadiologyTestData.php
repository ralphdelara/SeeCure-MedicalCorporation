<?php

namespace App\Models;

use App\Traits\CorrectTimezone;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $radiology_id
 * @property int|null $radiology_package_id
 * @property int $radiology_type_id
 * @property int $radiology_test_id
 * @property string|null $remarks
 * @property string $created_by
 * @property string|null $last_modified_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User $createdBy
 * @property-read Collection<int, RadiologyTestFieldData> $fields
 * @property-read int|null $fields_count
 * @property-read Radiology $radiology
 * @property-read User|null $lastModifiedBy
 * @property-read RadiologyPackage|null $package
 * @property-read RadiologyTest $test
 * @property-read RadiologyType $type
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereRadiologyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereRadiologyPackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereRadiologyTestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereRadiologyTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereLastModifiedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RadiologyTestData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'radiology_id',
    'radiology_package_id',
    'radiology_type_id',
    'radiology_test_id',
    'created_by',
    'last_modified_by',
])]
class RadiologyTestData extends Model
{
    use CorrectTimezone, HasUuids;

    public $table = 'radiology_test_data';

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class, 'radiology_id', 'id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(RadiologyPackage::class, 'radiology_package_id', 'id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(RadiologyType::class, 'radiology_type_id', 'id');
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(RadiologyTest::class, 'radiology_test_id', 'id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(RadiologyTestFieldData::class);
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
