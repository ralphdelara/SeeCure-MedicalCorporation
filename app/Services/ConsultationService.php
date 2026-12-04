<?php

namespace App\Services;

use App\Enums\SignsOrSymptomEnum;
use App\Enums\VisitStatusEnum;
use App\Events\ConsultationViewed;
use App\Events\Icd10CodeSaved;
use App\Events\SignsOrSymptomsSaved;
use App\Models\Consultation;
use App\Models\ConsultationAudit;
use App\Models\ConsultationSoap;
use App\Models\Diagnosis;
use App\Models\DiagnosisIcd10Code;
use App\Models\Icd10Code;
use App\Models\Laboratory;
use App\Models\Patient;
use App\Models\PatientVitalSign;
use App\Models\Prescription;
use App\Models\Radiology;
use App\Models\Visit;
use Arr;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Stevebauman\Purify\Facades\Purify;

class ConsultationService
{
    public function getConsultationList(
        ?string $keyword,
        ?string $status,
        string $path,
    ): array {
        $consultationList = Consultation::with([
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'age', 'gender_id', 'patient_suffix_id');
            },
            'visit.patient.suffix',
            'visit.patient.gender',
            'visit.priorityTypes',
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
            'guardianRelationship' => function ($query) {
                $query->select('id', 'name');
            },
            'patientVitalSign' => function ($query) {
                $query->select('id', 'consultation_id', 'vital_sign_id', 'vital_sign_field_id', 'value');
            },
            'patientVitalSign.vitalSign' => function ($query) {
                $query->select('id', 'name');
            },
            'patientVitalSign.vitalSignField' => function ($query) {
                $query->select('id', 'name', 'unit');
            },
            'doctor' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'signsOrSymptoms',
            'doctor.professions',
            'doctor.specialties',
        ])->withExists([
            'visit as has_priority' => function ($query) {
                $query->whereHas('priorityTypes');
            },
        ]);

        if (! empty($keyword)) {
            $consultationList = $consultationList->whereHas('visit.patient', function ($query) use ($keyword) {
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
            $consultationList = $consultationList->where('is_completed', true);
        } elseif ($status === 'pending-today') {
            $consultationList = $consultationList->whereHas('visit', function ($query) {
                $query->where('visit_status_id', VisitStatusEnum::IN_CONSULTATION)
                    ->whereMonth('created_at', now()->format('m'))
                    ->whereDay('created_at', now()->format('d'))
                    ->whereYear('created_at', now()->format('Y'))
                    ->where('is_completed', false);
            });
        } else {
            $consultationList = $consultationList->whereHas('visit', function ($query) {
                $query->where('visit_status_id', VisitStatusEnum::IN_CONSULTATION)
                    ->where('is_completed', false);
            });
        }

        if ($status !== 'completed') {
            // emergency patients first
            $consultationList = $consultationList->orderBy(
                Visit::select('is_emergency')
                    ->whereColumn('visits.id', 'consultations.visit_id')
                    ->limit(1),
                'desc',
            );

            // priority patients first
            $consultationList = $consultationList->orderBy(
                'has_priority',
                'desc',
            );

            $consultationList = $consultationList->orderBy('created_at');
        } else {
            $consultationList = $consultationList->orderBy('created_at', 'desc');
        }

        $consultationList = $consultationList->paginate(50)
            ->withPath('/'.$path)->withQueryString();

        $tableData = $consultationList->collect()->toArray();
        $pageData = Arr::except($consultationList->toArray(), ['data']);
        $links = app(PageService::class)->limitLinks($consultationList, 5);
        $pageData['links'] = $links;

        return compact(
            'tableData',
            'pageData',
        );
    }

    public function getConsultationDetails(string $consultationId): ?array
    {
        abortIfInvalidUuid($consultationId);

        $consultation = Consultation::with([
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'age', 'gender_id', 'patient_suffix_id');
            },
            'visit.patient.suffix',
            'visit.patient.gender',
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
            'guardianRelationship' => function ($query) {
                $query->select('id', 'name');
            },
            'vitalSigns',
            'vitalSigns.vitalSign',
            'vitalSigns.vitalSignField',
            'vitalSigns.createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'vitalSigns.createdBy.professions',
            'vitalSigns.createdBy.specialties',
            'vitalSigns.lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'vitalSigns.lastModifiedBy.professions',
            'vitalSigns.lastModifiedBy.specialties',
            'doctor' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'signsOrSymptoms',
            'soap',
            'diagnosis',
            'diagnosis.icd10Codes',
            'diagnosis.icd10Codes.icd10Code',
            'prescriptions',
            'prescriptions.createdBy',
            'prescriptions.createdBy.professions',
            'prescriptions.createdBy.specialties',
            'prescriptions.lastModifiedBy',
            'prescriptions.lastModifiedBy.professions',
            'prescriptions.lastModifiedBy.specialties',
            
            // laboratory
            'visit.laboratory.remarks',
            'visit.laboratory.testData',
            'visit.laboratory.testData.type',
            'visit.laboratory.testData.test',
            'visit.laboratory.testData.fields' => function ($query) {
                $query->orderBy('id');
            },
            'visit.laboratory.testData.fields.field',
            'visit.laboratory.performedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.laboratory.performedBy.professions',
            'visit.laboratory.performedBy.specialties',
            'visit.laboratory.createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.laboratory.createdBy.professions',
            'visit.laboratory.createdBy.specialties',
            'visit.laboratory.lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.laboratory.lastModifiedBy.professions',
            'visit.laboratory.lastModifiedBy.specialties',
            // radiology
            'visit.radiology.testData',
            'visit.radiology.testData.type',
            'visit.radiology.testData.test',
            'visit.radiology.testData.fields' => function ($query) {
                $query->orderBy('id');
            },
            'visit.radiology.testData.fields.field',
            'visit.radiology.performedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.radiology.performedBy.professions',
            'visit.radiology.performedBy.specialties',
            'visit.radiology.createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.radiology.createdBy.professions',
            'visit.radiology.createdBy.specialties',
            'visit.radiology.lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'visit.radiology.lastModifiedBy.professions',
            'visit.radiology.lastModifiedBy.specialties',

            'documents',
            'documents.type',
            'documents.files',
            'documents.createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'documents.createdBy.professions',
            'documents.createdBy.specialties',
            'documents.lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'documents.lastModifiedBy.professions',
            'documents.lastModifiedBy.specialties',
        ])->find($consultationId);

        if (empty($consultation)) {
            abort(404);
        }

        ConsultationViewed::dispatch($consultation);
        $consultation = $consultation->toArray();

        return $consultation;
    }

    public function storeConsultation(
        string $visitId,
        array $consultDetails,
    ): string {
        $consultation = Consultation::create([
            'visit_id'                 => $visitId,
            'guardian_name'            => $consultDetails['guardian_name'],
            'guardian_contact_number'  => $consultDetails['guardian_contact_number'],
            'guardian_email'           => $consultDetails['guardian_email'],
            'guardian_relationship_id' => $consultDetails['guardian_relationship_id'],
            'doctor_id'                => $consultDetails['doctor_id'],
            'consult_reason'           => $consultDetails['consult_reason'] ?? '',
            'created_by'               => Auth::id(),
            'last_modified_by'         => Auth::id(),
        ]);

        // insert signs or symptoms
        $consultation->signsOrSymptoms()->sync($consultDetails['signs_or_symptoms_id']);

        ConsultationSoap::create([
            'consultation_id'  => $consultation->id,
            'created_by'       => Auth::id(),
            'last_modified_by' => Auth::id(),
        ]);

        Diagnosis::create([
            'consultation_id'  => $consultation->id,
            'created_by'       => Auth::id(),
            'last_modified_by' => Auth::id(),
        ]);

        return (string) $consultation->id;
    }

    public function getSmallPendingConsultationList(?string $type = ''): array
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
            'consultation',
            'consultation.doctor' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'consultation.doctor.professions',
            'consultation.signsOrSymptoms',
        ])->whereVisitStatusId(VisitStatusEnum::IN_CONSULTATION);
    
        if ($type === 'today') {
            $visit = $visit->whereMonth('created_at', now()->format('m'))
                ->whereDay('created_at', now()->format('d'))
                ->whereYear('created_at', now()->format('Y'));
        }

        return $visit->get()->toArray();
    }

    public function updateDetails(array $details): void
    {
        $id = $details['id'];
        unset($details['id']);

        $details['last_modified_by'] = Auth::id();

        $consultation = Consultation::find($id);
        $consultation->update($details);

        if (empty($details['signs_or_symptoms_id'])) {
            return;
        }

        $this->updateSignsOrSymptoms($consultation, $details['signs_or_symptoms_id']);
    }

    public function updateSoap(array $soapDetails): void
    {
        $id = $soapDetails['id'];

        $soapDetails['subjective'] = Purify::clean($soapDetails['subjective'] ?? '');
        $soapDetails['assessment'] = Purify::clean($soapDetails['assessment'] ?? '');
        $soapDetails['plan'] = Purify::clean($soapDetails['plan'] ?? '');

        unset($soapDetails['id']);

        $soapDetails['last_modified_by'] = Auth::id();

        ConsultationSoap::findOrFail($id)->update($soapDetails);
    }

    public function updateDiagnosis(array $diagnosisDetails): void
    {
        $icd10Ids = $diagnosisDetails['icd10Ids'];

        $id = $diagnosisDetails['id'];

        unset($diagnosisDetails['id']);
        unset($diagnosisDetails['icd10Ids']);

        $diagnosisDetails['diagnosis'] = Purify::clean($diagnosisDetails['diagnosis'] ?? '');

        $diagnosisDetails['last_modified_by'] = Auth::id();

        $diagnosis = Diagnosis::with('icd10Codes', 'consultation')->find($id);
        $diagnosis->update($diagnosisDetails);

        $this->updateIcd10Code($diagnosis, $icd10Ids);
    }

    public function addOrUpdatePrescription(array $prescriptionDetails): void
    {
        $id = $prescriptionDetails['id'];

        unset($prescriptionDetails['id']);
        unset($prescriptionDetails['created_by']);

        if (empty($id)) {
            $prescriptionDetails['created_by'] = Auth::id();
        }

        $prescriptionDetails['last_modified_by'] = Auth::id();

        Prescription::updateOrCreate(
            ['id' => $id],
            $prescriptionDetails,
        );
    }

    public function addOrUpdateVitalSigns(array $vitalSignDetails, array $fields): void
    {
        $id = $vitalSignDetails['id'] ?? null;
        unset($vitalSignDetails['id']);

        if (empty($id)) {
            $vitalSignDetails['created_by'] = Auth::id();
        } else {
            unset($vitalSignDetails['consultation_id']);
            unset($vitalSignDetails['patient_id']);
            unset($vitalSignDetails['vital_sign_id']);
            unset($vitalSignDetails['vital_sign_field_id']);
        }

        $vitalSignDetails['last_modified_by'] = Auth::id();

        foreach ($fields as $field => $value) {
            if (empty($id)) {
                $vitalSignDetails['vital_sign_field_id'] = str_replace('field_id_', '', $field);
            }

            $vitalSignDetails['value'] = $value;

            PatientVitalSign::updateOrCreate(
                ['id' => $id],
                $vitalSignDetails,
            );
        }
    }

    public function getAuditLog(string $consultationId): array
    {
        return ConsultationAudit::with([
            'createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'createdBy.professions',
            'createdBy.specialties',
            'auditType',
        ])
            ->select('audit_type_id', 'data', 'created_by', 'created_at')
            ->where('consultation_id', $consultationId)
            ->orderBy('created_at', 'desc')
            ->get()->toArray();
    }

    public function updateSignsOrSymptoms(
        Consultation $consultation,
        array $signsOrSymptomIds,
    ): void {
        $audit = $consultation->signsOrSymptoms()->sync($signsOrSymptomIds);

        if (
            empty($audit['attached'])
            && empty($audit['detached'])
        ) {
            return;
        }

        SignsOrSymptomsSaved::dispatch(
            getRelatedAuditFields(
                SignsOrSymptomEnum::getDescriptionLists(),
                $audit,
            ),
            $consultation->id,
        );
    }

    public function updateIcd10Code(
        Diagnosis $diagnosis,
        array $ids,
    ): void {
        $diagnosis->loadMissing('consultation');
        $deletedRes = DiagnosisIcd10Code::with('icd10Code')->where('diagnosis_id', $diagnosis->id)->get()->toArray();
        $added = Icd10Code::whereIn('id', $ids);
        $deleted = array_column($deletedRes, 'icd10_code');

        $newDeleted = array_values(array_diff(array_column($deleted, 'code'), $added->pluck('code')->toArray()));
        $newAdded = array_values(array_diff($added->pluck('code')->toArray(), array_column($deleted, 'code')));

        $newDeletedIds = array_values(array_diff(array_column($deleted, 'id'), $added->pluck('id')->toArray()));
        $newAddedIds = array_values(array_diff($added->pluck('id')->toArray(), array_column($deleted, 'id')));

        if (
            empty($newDeletedIds)
            && empty($newAdded)
        ) {
            return;
        }

        $deleteIcd10 = [];
        foreach ($newDeletedIds as $key => $id) {
            $deleteIcd10[] = $deletedRes[$key]['id'];
        }

        DiagnosisIcd10Code::destroy($deleteIcd10);

        $insertIcd10 = [];
        foreach ($newAddedIds as $id) {
            $insertIcd10[] = [
                'diagnosis_id'  => $diagnosis->id,
                'icd10_code_id' => $id,
            ];
        }

        DiagnosisIcd10Code::fillAndInsert($insertIcd10);

        Icd10CodeSaved::dispatch(
            [
                'added'   => $newAdded,
                'deleted' => $newDeleted,
            ],
            $diagnosis->consultation->id,
        );
    }

    public function completeConsultation(string $consultationId)
    {
        $consultation = Consultation::with('visit', 'visit.billing', 'visit.laboratory', 'visit.patient', 'visit.consultation', 'visit.radiology')
            ->find($consultationId);
        $visit = $consultation->visit;

        if ($consultation->is_completed) {
            abort(404);
        }

        $consultation->update([
            'is_completed' => true,
        ]);

        $lab = app(VisitService::class)->getPendingData($visit->laboratory?->toArray() ?? []);
        $radio = app(VisitService::class)->getPendingData($visit->radiology?->toArray() ?? []);

        // check if has pending laboratory or radiology before moving to Billing
        $laboratoryId = null;
        $radiologyId = null;
        if ($lab['pending']) {
            $laboratoryId = $lab['id'];
        }
        if ($radio['pending']) {
            $radiologyId = $radio['id'];
        }

        if ($lab['pending'] || $radio['pending']) {
            // set to null to prevent adding consultation in billing if has pending
            $consultationId = null;
        } else {
            // set to consultationId to proceed with consultation fee
            $consultationId = $consultation->id;
        }

        // if laboratoryId and radiologyId is null then proceed to consultation fee
        app(BillingService::class)->storeBilling(
            visitId: $visit->id,
            laboratoryId: $laboratoryId,
            radiologyId: $radiologyId,
            consultationId: $consultationId,
        );

        $lab = app(VisitService::class)->getPendingData($consultation->visit->laboratory?->toArray() ?? []);
        $radio = app(VisitService::class)->getPendingData($consultation->visit->radiology?->toArray() ?? []);

        // check if has pending laboratory or radiology before moving to Billing
        if (
            ! $lab['pending']
            && ! $radio['pending']
        ) {
            // create pharmacy record if theres no pending lab/radio and consultation is completed
            // pharmacy is optional so its not required for patient to go to pharmacy inorder
            // to complete the visit
            app(PharmacyService::class)->storePharmacy(
                visit: $visit,
                prescriptions: $visit->consultation->prescriptions->toArray(),
            );
        }

        // move patient to billing
        $visit->update([
            'visit_status_id' => VisitStatusEnum::IN_BILLING,
        ]);
    }
}
