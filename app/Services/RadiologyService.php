<?php

namespace App\Services;

use App\Enums\AuditTypeEnum;
use App\Enums\VisitStatusEnum;
use App\Events\RadiologyViewed;
use App\Models\Consultation;
use App\Models\Radiology;
use App\Models\RadiologyAudit;
use App\Models\RadiologyField;
use App\Models\RadiologyPackage;
use App\Models\RadiologyPackageTest;
use App\Models\RadiologyRemark;
use App\Models\RadiologyTest;
use App\Models\RadiologyTestField;
use App\Models\RadiologyTestFieldData;
use App\Models\RadiologyType;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Arr;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class RadiologyService
{
    public function getRadiologyList(
        ?string $keyword,
        ?string $status,
        string $path,
    ): array {
        $radiologyList = Radiology::with([
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'patient_suffix_id', 'gender_id');
            },
            'visit.patient.suffix',
            'visit.patient.gender',
            'visit.priorityTypes',
            'testData',
            'testData.package',
            'testData.type',
            'testData.test',
            'testData.fields',
            'createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'createdBy.professions',
            'createdBy.specialties',
            'lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'lastModifiedBy.professions',
            'lastModifiedBy.specialties',
            'lastModifiedBy',
        ])->withExists([
            'visit as has_priority' => function ($query) {
                $query->whereHas('priorityTypes');
            },
        ]);

        if (! empty($keyword)) {
            $radiologyList = $radiologyList->whereHas('visit.patient', function ($query) use ($keyword) {
                /** @var Builder|Patient $query */

                // Group the OR conditions inside a sub-query callback
                $query->where(function ($subQuery) use ($keyword) {
                    $searchKeyword = strtolower($keyword);

                    $subQuery->whereBlind('last_name_index', 'last_name_index', $searchKeyword)
                        ->orWhereBlind('first_name_index', 'first_name_index', $searchKeyword)
                        ->orWhereBlind('middle_name_index', 'middle_name_index', $searchKeyword);
                });
            });
        }

        if ($status === 'completed') {
            $radiologyList = $radiologyList->where('is_completed', true);
        } else {
            $radiologyList = $radiologyList->whereHas('visit', function ($query) {
                $query->where('visit_status_id', VisitStatusEnum::IN_RADIOLOGY)
                    ->where('is_completed', false);
            });
        }

        if ($status !== 'completed') {
            // emergency patients first
            $radiologyList = $radiologyList->orderBy(
                Visit::select('is_emergency')
                    ->whereColumn('visits.id', 'radiology.visit_id')
                    ->limit(1),
                'desc',
            );

            // priority patients first
            $radiologyList = $radiologyList->orderBy(
                'has_priority',
                'desc',
            );

            $radiologyList = $radiologyList->orderBy('created_at');
        } else {
            $radiologyList = $radiologyList->orderBy('created_at', 'desc');
        }

        $radiologyList = $radiologyList->paginate(50)
            ->withPath('/'.$path)->withQueryString();

        $tableData = $radiologyList->collect()->toArray();
        $pageData = Arr::except($radiologyList->toArray(), ['data']);
        $links = app(PageService::class)->limitLinks($radiologyList, 5);
        $pageData['links'] = $links;

        return compact(
            'tableData',
            'pageData',
        );
    }

    public function storeRadiology(
        string $visitId,
        array $radiologyDetails,
    ): string {
        $radiology = Radiology::create([
            'visit_id'         => $visitId,
            'created_by'       => Auth::id(),
            'last_modified_by' => Auth::id(),
        ]);

        $testIds = $radiologyDetails['other_radiology_test_ids'];

        $radiology->packageData()->sync([$radiologyDetails['radiology_package_id']]);

        $packageTestIds = [];

        $testIds = array_merge($testIds, $packageTestIds);

        $tests = RadiologyTest::with('package', 'type', 'fields')->whereIn('id', $testIds)->get()->toArray();
        $insertTests = [];
        $auditFields = [];

        foreach ($tests as $test) {
            $auditFields[] = $test['name'];

            $insertTests[] = [
                'radiology_id'         => $radiology->id,
                'radiology_package_id' => $test['package'] ? $test['package']['id'] : null,
                'radiology_type_id'    => $test['type']['id'],
                'radiology_test_id'    => $test['id'],
                'created_by'            => Auth::id(),
                'last_modified_by'      => Auth::id(),
            ];
        }

        $testDataIds = $radiology->testData()->createMany($insertTests)
            ->pluck('id', 'radiology_test_id');

        $fields = RadiologyTestField::whereIn('radiology_test_id', $testIds)
            ->orderBy('radiology_field_id')->get()->toArray();

        $insertTestFields = [];

        $testFieldIds = [];

        // Arrange to ascending order
        usort($fields, fn($a, $b) => $a['radiology_field_id'] <=> $b['radiology_field_id']);

        foreach ($fields as $field) {
            if (in_array($field['radiology_field_id'], $testFieldIds)) {
                continue;
            }

            $insertTestFields[] = [
                'radiology_id'           => $radiology->id,
                'radiology_test_data_id' => $testDataIds[$field['radiology_test_id']],
                'radiology_field_id'     => $field['radiology_field_id'],
                'created_by'              => Auth::id(),
                'last_modified_by'        => Auth::id(),
            ];
            $testFieldIds[] = $field['radiology_field_id'];
        }

        $auditData = [
            'title'  => 'Radiology Tests has been added.',
            'fields' => [[
                'field' => 'Tests',
                'from'  => null,
                'to'    => implode(', ', $auditFields),
            ],
            ]];

        RadiologyAudit::create([
            'radiology_id' => $radiology->id,
            'audit_type_id' => AuditTypeEnum::ADD,
            'data'          => json_encode($auditData),
            'created_by'    => Auth::id(),
        ]);

        RadiologyTestFieldData::fillAndInsert($insertTestFields);

        return $radiology->id;
    }

    public function getRadiologyFormOptions(): array
    {
        $radiologyPackageOptions = RadiologyPackage::all();

        return compact(
            'radiologyPackageOptions',
        );
    }

    public function getTests(string $packageId): array
    {
        //$selectedPackage = RadiologyPackage::with('tests')->find($packageId)->toArray();
        //$excludedTestIds = array_column($selectedPackage['tests'], 'id');

        $selectedPackage = RadiologyPackage::find($packageId)->toArray();
        $excludedTestIds = [];

        $otherTests = RadiologyTest::with('type')->whereNotIn('id', $excludedTestIds)->get()->toArray();

        $arrayTests = [];

        // this adds the available tests per type
        foreach ($otherTests as $test) {
            $arrayTests[$test['type']['name']][] = $test;
        }

        $otherTests = [];

        // this parses the array data to make it easily readable in front end
        foreach ($arrayTests as $key => $arrayValue) {
            $otherTests[] = [
                'type'  => $key,
                'tests' => $arrayValue,
            ];
        }

        return compact('selectedPackage', 'otherTests');
    }

    public function getRadiologyDetails(string $id): ?array
    {
        abortIfInvalidUuid($id);

        $radiology = Radiology::with([
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'age', 'gender_id', 'patient_suffix_id');
            },
            'visit.patient.gender' => function ($query) {
                $query->select('id', 'name');
            },
            'testData',
            'testData.type',
            'testData.test',
            'testData.fields' => function ($query) {
                $query->orderBy('id');
            },
            'testData.fields.field',
            'performedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'performedBy.professions',
            'performedBy.specialties',
            'createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'createdBy.professions',
            'createdBy.specialties',
            'lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'lastModifiedBy.professions',
            'lastModifiedBy.specialties',
        ])->find($id);

        if (empty($radiology)) {
            abort(404);
        }

        $moveToText = 'Completed';

        if ($radiology->visit->has_consultation) {
            $moveToText = 'Consultation';
        }

        RadiologyViewed::dispatch($radiology);

        $radiology = $radiology->toArray();

        $testFields = [];
        $testTypes = array_column(array_column($radiology['test_data'], 'type'), 'name', 'id');

        foreach ($testTypes as $key => $type) {
            $tests = array_filter($radiology['test_data'], function ($item) use ($key) {
                return $item['radiology_type_id'] === $key;
            });

            $testFields[] = [
                'type_id' => $key,
                'type'    => $type,
                'tests'   => array_values($tests), // array_values resets key to 0
            ];
        }

        $radiology['test_data'] = $testFields;
        $radiology['moveToText'] = $moveToText;

        return $radiology;
    }

    public function getAuditLog(string $radiologyId): array
    {
        return RadiologyAudit::with([
            'createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'createdBy.professions',
            'createdBy.specialties',
            'auditType',
        ])
            ->select('audit_type_id', 'data', 'created_by', 'created_at')
            ->where('radiology_id', $radiologyId)
            ->orderBy('created_at', 'desc')
            ->get()->toArray();
    }

    public function updateDetails(array $details): void
    {
        $id = $details['id'];

        unset($details['id']);

        $details['last_modified_by'] = Auth::id();

        $this->updateLabFields($id, $details);

        $this->updateTestFields($id, $details);
    }

    public function updateLabFields(string $id, array $details): void
    {

        $fields = [];
        $updateFields = [];
        $lab = Radiology::with(
            'performedBy',
            'performedBy.professions',
            'performedBy.specialties',
        )->find($id);

        if ($lab->performed_by !== $details['performed_by']) {
            $fields['performed_by'] = $details['performed_by'];
            $newPerformedBy = User::with('professions', 'specialties')->find($details['performed_by']);

            $updateFields[] = [
                'field' => 'Performed By',
                'from'  => $lab->performedBy?->full_name,
                'to'    => $newPerformedBy?->full_name,
            ];
        }

        $datePerformed = $details['date_performed'];
        if (! empty($datePerformed)) {
            $datePerformed = Carbon::parse($details['date_performed'])?->format('M d, Y');
        }
        if ($lab->date_performed?->format('M d, Y') !== $datePerformed) {
            $updateFields[] = [
                'field' => 'Date Performed',
                'from'  => $lab->date_performed?->format('M d, Y'),
                'to'    => $datePerformed,
            ];
        }

        if (! empty($updateFields)) {
            Radiology::find($id)->update([
                'performed_by'   => $details['performed_by'],
                'date_performed' => $details['date_performed'],
            ]);

            $this->logAudit(
                $id,
                AuditTypeEnum::UPDATE,
                'Radiology has been updated.',
                $updateFields,
            );
        }
    }

    public function updateTestFields(string $id, array $details): void
    {
        $fields = [];
        $updateFields = [];

        $allFields = RadiologyField::select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $prevTestFieldData = RadiologyTestFieldData::select('radiology_field_id', 'value')
            ->where('radiology_id', $id)
            ->get()->pluck('value', 'radiology_field_id')->toArray();

        foreach ($details as $key => $value) {
            if (
                ! str_contains($key, 'field_')
            ) {
                continue;
            }

            $ids = explode('_', str_replace('field_', '', $key));

            // used double equal for both null and empty string
            if ($prevTestFieldData[$ids[2]] == $value) {
                continue;
            }

            $updateFields[] = [
                'field' => $allFields[$ids[2]],
                'from'  => $prevTestFieldData[$ids[2]],
                'to'    => $value,
            ];

            $fields[] = [
                'radiology_id'           => $id,
                'id'                      => $ids[1],
                'radiology_test_data_id' => $ids[0],
                'radiology_field_id'     => (int) $ids[2],
                'value'                   => Crypt::encryptString($value),
                'created_by'              => Auth::id(),
                'last_modified_by'        => Auth::id(),
                'updated_at'              => now(),
            ];
        }

        if (empty($updateFields)) {
            return;
        }

        RadiologyTestFieldData::upsert(
            $fields,
            uniqueBy: ['id'],
            update: ['value', 'last_modified_by', 'updated_at'],
        );

        $this->logAudit(
            $id,
            AuditTypeEnum::UPDATE,
            'Radiology Test Field has been updated.',
            $updateFields,
        );
    }

    public function completeRadiology(string $id)
    {
        $radiology = Radiology::with('visit', 'visit.consultation', 'visit.radiology')
            ->find($id);

        if ($radiology->is_completed) {
            abort(404);
        }

        $radiology->update([
            'is_completed' => true,
        ]);

        if ($radiology->visit->has_consultation) {
            // move to consultation if theres no pending radiology
            Visit::find($radiology->visit->id)->update([
                'visit_status_id' => VisitStatusEnum::IN_CONSULTATION,
            ]);

            // set is_completed to false to activate Consultation Data
            // because only one consultation data is allowed per visit
            Consultation::find($radiology->visit->consultation->id)->update([
                'is_completed' => false,
            ]);
        } else {
            // complete the patient visit if theres nothing else
            Visit::find($radiology->visit->id)->update([
                'visit_status_id' => VisitStatusEnum::COMPLETED,
            ]);

            // delete patient info if walk in
            if ($radiology->visit->is_walk_in) {
                app(PatientService::class)->deletePatient($radiology->visit->patient_id);
            }
        }
    }

    public function getSmallPendingRadiologyList(?string $type = ''): array
    {
        $visit = Visit::with([
            'patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'patient_suffix_id', 'age', 'gender_id');
            },
            'patient.gender' => function ($query) {
                $query->select('id', 'name');
            },
            'patient.suffix' => function ($query) {
                $query->select('id', 'name');
            },
        ])->whereVisitStatusId(VisitStatusEnum::IN_RADIOLOGY);
    
        if ($type === 'today') {
            $visit = $visit->whereMonth('created_at', now()->format('m'))
                ->whereDay('created_at', now()->format('d'))
                ->whereYear('created_at', now()->format('Y'));
        }

        return $visit->get()->toArray();
    }

    public function logAudit(
        string $id,
        AuditTypeEnum $auditTypeEnum,
        string $title = '',
        array $auditFields = [],
    ): void {
        $auditData = [
            'title'  => $title,
            'fields' => $auditFields,
        ];

        RadiologyAudit::create([
            'radiology_id' => $id,
            'audit_type_id' => $auditTypeEnum,
            'data'          => json_encode($auditData),
            'created_by'    => Auth::id(),
        ]);
    }
}
