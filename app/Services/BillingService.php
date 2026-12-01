<?php

namespace App\Services;

use App\Enums\BillingTypeEnum;
use App\Enums\DiscountTypeEnum;
use App\Enums\LaboratoryPackageEnum;
use App\Enums\RadiologyPackageEnum;
use App\Enums\VisitStatusEnum;
use App\Events\BillingViewed;
use App\Models\Billing;
use App\Models\BillingAudit;
use App\Models\BillingDetail;
use App\Models\BillingSupplies;
use App\Models\Laboratory;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\Visit;
use Arr;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BillingService
{
    public function getBillingList(
        ?string $keyword,
        ?string $status,
        string $path,
    ): array {
        $billingList = Billing::with([
            'visit',
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'age', 'gender_id', 'patient_suffix_id');
            },
            'visit.patient.suffix',
            'visit.patient.gender',
            'visit.priorityTypes',
            'details',
            'details.type',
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
        ])->withExists([
            'visit as has_priority' => function ($query) {
                $query->whereHas('priorityTypes');
            },
        ]);

        if (! empty($keyword)) {
            $billingList = $billingList->whereHas('visit.patient', function ($query) use ($keyword) {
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
            $billingList = $billingList->where('is_completed', true);
        } elseif ($status === 'pending-today') {
            // Dont add IN_BILLING filter because it contradicts with pharmacy
            $billingList = $billingList->whereMonth('created_at', now()->format('m'))
                ->whereDay('created_at', now()->format('d'))
                ->whereYear('created_at', now()->format('Y'))
                ->where('is_completed', false);
        } else {
            // Dont add IN_BILLING filter because it contradicts with pharmacy
            $billingList = $billingList->where('is_completed', false);
        }

        if ($status !== 'completed') {
            // emergency patients first
            $billingList = $billingList->orderBy(
                Visit::select('is_emergency')
                    ->whereColumn('visits.id', 'billing.visit_id')
                    ->limit(1),
                'desc',
            );

            // priority patients first
            $billingList = $billingList->orderBy(
                'has_priority',
                'desc',
            );

            $billingList = $billingList->orderBy('created_at');
        } else {
            $billingList = $billingList->orderBy('created_at', 'desc');
        }

        $billingList = $billingList->paginate(50)
            ->withPath('/'.$path)->withQueryString();

        $tableData = $billingList->collect()->toArray();
        $pageData = Arr::except($billingList->toArray(), ['data']);
        $links = app(PageService::class)->limitLinks($billingList, 5);
        $pageData['links'] = $links;

        return compact(
            'tableData',
            'pageData',
        );
    }

    public function storeBilling(
        string $visitId,
        ?string $laboratoryId = null,
        ?string $radiologyId = null,
        ?string $consultationId = null,
    ): string {
        $billing = Billing::create([
            'visit_id'           => $visitId,
            'transaction_header' => Carbon::now()->format('Ymd'),
            'created_by'         => Auth::id(),
            'last_modified_by'   => Auth::id(),
        ]);

        $totalPrice = 0;
        $totalDiscount = 0;
        $totalNettPrice = 0;
        $totalQuantity = 0;

        // create billing for consultation
        if (! empty($consultationId)) {
            $totalQuantity += 1;
            $this->storeConsultationBilling($billing);
        }

        // create billing for laboratory
        if (! empty($laboratoryId)) {
            $labCosts = $this->storeLabBilling($billing->id, $laboratoryId);
            $totalPrice += $labCosts['totalPrice'];
            $totalDiscount += $labCosts['totalDiscount'];
            $totalQuantity += $labCosts['totalQuantity'];
            $totalNettPrice += $labCosts['totalNettPrice'];
        }

        // create billing for radiology
        if (! empty($radiologyId)) {
            $radioCosts = $this->storeRadioBilling($billing->id, $radiologyId);
            $totalPrice += $radioCosts['totalPrice'];
            $totalDiscount += $radioCosts['totalDiscount'];
            $totalQuantity += $radioCosts['totalQuantity'];
            $totalNettPrice += $radioCosts['totalNettPrice'];
        }

        $billing->update([
            'total_cost_price' => $totalPrice,
            'total_quantity'   => $totalQuantity,
            'total_price'      => $totalPrice,
            'total_discount'   => $totalDiscount,
            'total_tax_amount' => $totalNettPrice - ($totalPrice - $totalDiscount),
            'total_nett_price' => $totalNettPrice,
        ]);

        return $billing->id;
    }

    public function storeConsultationBilling(Billing $billing): void
    {
        BillingDetail::create([
            'billing_id'       => $billing->id,
            'billing_type_id'  => BillingTypeEnum::CONSULTATION,
            'name'             => BillingTypeEnum::CONSULTATION->description(),
            'created_by'       => Auth::id(),
            'last_modified_by' => Auth::id(),
        ]);
    }

    public function storeLabBilling(string $billingId, string $laboratoryId): array
    {
        $labDetails = [];
        $totalPrice = 0;
        $totalNettPrice = 0;
        $totalQuantity = 0;
        $totalDiscount = 0;

        $laboratory = Laboratory::with('testData', 'testData.test', 'testData.fields', 'packageData.tests', 'visit')->find($laboratoryId);
        $packageTestIds = [];

        if (! empty($laboratory->visit->patient->date_of_birth)) {
            $isSenior = (int) $laboratory->visit->patient->age_computed >= 60;
        } else {
            $isSenior = false;
        }

        $isPwd = $laboratory->visit->patient->is_pwd;

        // add lab package price

        foreach ($laboratory->packageData as $package) {
            if ($package->id === LaboratoryPackageEnum::CUSTOM->value) {
                continue;
            }

            if ($isSenior || $isPwd) {
                $discountPercent = match (true) {
                    $isSenior => config('amounts.senior_discount_percent'),
                    $isPwd    => config('amounts.pwd_discount_percent'),
                };
                $discount = (float) $package->price * ($discountPercent / 100);
                $nettPrice = (float) $package->price - $discount;

                $discountTypeId = match (true) {
                    $isSenior => DiscountTypeEnum::SENIOR->value,
                    $isPwd    => DiscountTypeEnum::PWD->value,
                };
            } else {
                $discountPercent = null;
                $discount = null;
                $discountTypeId = null;
                $nettPrice = $package->price;
            }

            $totalPrice += (float) $package->price;
            $totalNettPrice += (float) $nettPrice;
            $totalDiscount += $discount ?? 0;
            $totalQuantity += 1;

            $labDetails[] = [
                'billing_id'       => $billingId,
                'billing_type_id'  => BillingTypeEnum::LABORATORY,
                'name'             => $package->name,
                'cost_price'       => $package->price,
                'total_price'      => $package->price,
                'discount_percent' => $discountPercent,
                'discount'         => $discount,
                'discount_type_id' => $discountTypeId,
                'nett_price'       => $nettPrice,
                'created_by'       => Auth::id(),
                'last_modified_by' => Auth::id(),
            ];

            foreach ($package->tests as $test) {
                $packageTestIds[] = $test->id;
            }
        }

        // add lab test price

        foreach ($laboratory->testData as $data) {
            if (in_array($data->laboratory_test_id, $packageTestIds)) {
                continue;
            }

            if ($isSenior || $isPwd) {
                $discountPercent = match (true) {
                    $isSenior => config('amounts.senior_discount_percent'),
                    $isPwd    => config('amounts.pwd_discount_percent'),
                };
                $discount = (float) $data->test->price * ($discountPercent / 100);
                $nettPrice = (float) $data->test->price - $discount;

                $discountTypeId = match (true) {
                    $isSenior => DiscountTypeEnum::SENIOR->value,
                    $isPwd    => DiscountTypeEnum::PWD->value,
                };
            } else {
                $discountPercent = null;
                $discount = null;
                $discountTypeId = null;
                $nettPrice = $data->test->price;
            }

            $totalPrice += (float) $data->test->price;
            $totalNettPrice += (float) $nettPrice;
            $totalDiscount += $discount ?? 0;
            $totalQuantity += 1;

            $labDetails[] = [
                'billing_id'       => $billingId,
                'billing_type_id'  => BillingTypeEnum::LABORATORY,
                'name'             => $data->test->name ?? 'N/A',
                'cost_price'       => (float) $data->test->price,
                'total_price'      => (float) $data->test->price,
                'discount_percent' => $discountPercent,
                'discount'         => $discount,
                'discount_type_id' => $discountTypeId,
                'nett_price'       => $nettPrice,
                'created_by'       => Auth::id(),
                'last_modified_by' => Auth::id(),
            ];
        }

        BillingDetail::fillAndInsert($labDetails);

        return [
            'totalPrice'     => $totalPrice,
            'totalQuantity'  => $totalQuantity,
            'totalDiscount'  => $totalDiscount,
            'totalNettPrice' => $totalNettPrice,
        ];
    }

    public function storeRadioBilling(string $billingId, string $radiologyId): array
    {
        $labDetails = [];
        $totalPrice = 0;
        $totalNettPrice = 0;
        $totalQuantity = 0;
        $totalDiscount = 0;

        $radiology = Radiology::with('testData', 'testData.test', 'testData.fields', 'packageData.tests', 'visit')->find($radiologyId);
        $packageTestIds = [];

        if (! empty($radiology->visit->patient->date_of_birth)) {
            $isSenior = (int) $radiology->visit->patient->age_computed >= 60;
        } else {
            $isSenior = false;
        }

        $isPwd = $radiology->visit->patient->is_pwd;

        // add lab package price

        foreach ($radiology->packageData as $package) {
            if ($package->id === RadiologyPackageEnum::CUSTOM->value) {
                continue;
            }

            if ($isSenior || $isPwd) {
                $discountPercent = match (true) {
                    $isSenior => config('amounts.senior_discount_percent'),
                    $isPwd    => config('amounts.pwd_discount_percent'),
                };
                $discount = (float) $package->price * ($discountPercent / 100);
                $nettPrice = (float) $package->price - $discount;

                $discountTypeId = match (true) {
                    $isSenior => DiscountTypeEnum::SENIOR->value,
                    $isPwd    => DiscountTypeEnum::PWD->value,
                };
            } else {
                $discountPercent = null;
                $discount = null;
                $discountTypeId = null;
                $nettPrice = $package->price;
            }

            $totalPrice += (float) $package->price;
            $totalNettPrice += (float) $nettPrice;
            $totalDiscount += $discount ?? 0;
            $totalQuantity += 1;

            $labDetails[] = [
                'billing_id'       => $billingId,
                'billing_type_id'  => BillingTypeEnum::RADIOLOGY,
                'name'             => $package->name,
                'cost_price'       => $package->price,
                'total_price'      => $package->price,
                'discount_percent' => $discountPercent,
                'discount'         => $discount,
                'discount_type_id' => $discountTypeId,
                'nett_price'       => $nettPrice,
                'created_by'       => Auth::id(),
                'last_modified_by' => Auth::id(),
            ];

            foreach ($package->tests as $test) {
                $packageTestIds[] = $test->id;
            }
        }

        // add lab test price

        foreach ($radiology->testData as $data) {
            if (in_array($data->radiology_test_id, $packageTestIds)) {
                continue;
            }

            if ($isSenior || $isPwd) {
                $discountPercent = match (true) {
                    $isSenior => config('amounts.senior_discount_percent'),
                    $isPwd    => config('amounts.pwd_discount_percent'),
                };
                $discount = (float) $data->test->price * ($discountPercent / 100);
                $nettPrice = (float) $data->test->price - $discount;

                $discountTypeId = match (true) {
                    $isSenior => DiscountTypeEnum::SENIOR->value,
                    $isPwd    => DiscountTypeEnum::PWD->value,
                };
            } else {
                $discountPercent = null;
                $discount = null;
                $discountTypeId = null;
                $nettPrice = $data->test->price;
            }

            $totalPrice += (float) $data->test->price;
            $totalNettPrice += (float) $nettPrice;
            $totalDiscount += $discount ?? 0;
            $totalQuantity += 1;

            $labDetails[] = [
                'billing_id'       => $billingId,
                'billing_type_id'  => BillingTypeEnum::RADIOLOGY,
                'name'             => $data->test->name ?? 'N/A',
                'cost_price'       => (float) $data->test->price,
                'total_price'      => (float) $data->test->price,
                'discount_percent' => $discountPercent,
                'discount'         => $discount,
                'discount_type_id' => $discountTypeId,
                'nett_price'       => $nettPrice,
                'created_by'       => Auth::id(),
                'last_modified_by' => Auth::id(),
            ];
        }

        BillingDetail::fillAndInsert($labDetails);

        return [
            'totalPrice'     => $totalPrice,
            'totalQuantity'  => $totalQuantity,
            'totalDiscount'  => $totalDiscount,
            'totalNettPrice' => $totalNettPrice,
        ];
    }

    public function getSmallPendingBillingList(?string $type = ''): array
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
            'billing',
        ])->whereVisitStatusId(VisitStatusEnum::IN_BILLING);
    
        if ($type === 'today') {
            $visit = $visit->whereMonth('created_at', now()->format('m'))
                ->whereDay('created_at', now()->format('d'))
                ->whereYear('created_at', now()->format('Y'));
        }

        return $visit->get()->toArray();
    }

    public function getBillingDetails(string $billingId): ?array
    {
        abortIfInvalidUuid($billingId);

        $billing = Billing::with([
            'visit',
            'visit.patient' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name', 'age', 'gender_id', 'patient_suffix_id');
            },
            'visit.patient.suffix',
            'visit.patient.gender',
            'visit.consultation' => function ($query) {
                $query->select('id', 'visit_id', 'is_completed');
            },
            'visit.laboratory' => function ($query) {
                $query->select('id', 'visit_id');
            },
            'visit.radiology' => function ($query) {
                $query->select('id', 'visit_id');
            },
            'details' => function ($query) {
                $query->orderBy('nett_price');
            },
            'details.supply',
            'details.type',
            'details.createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'details.createdBy.professions',
            'details.createdBy.specialties',
            'details.lastModifiedBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'details.lastModifiedBy.professions',
            'details.lastModifiedBy.specialties',
        ])->find($billingId);

        if (empty($billing)) {
            abort(404);
        }

        BillingViewed::dispatch($billing);

        $moveToText = 'Cashier';

        $billing = $billing->toArray();
        $billing['moveToText'] = $moveToText;

        $billing['supplies'] = BillingSupplies::with([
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
        ])->orderBy('id')->get();

        return $billing;
    }

    public function completeBilling(string $id)
    {
        $billing = Billing::with(
            'visit',
            'visit.laboratory',
            'visit.radiology',
            'visit.consultation',
            'visit.consultation.prescriptions',
        )->find($id);

        $billing->update([
            'is_completed' => true,
        ]);

        // create cashier details
        app(CashierService::class)->storeCashier(
            visitId: $billing->visit_id,
            billingId: $billing->id,
        );

        // move to cashier
        $billing->visit->update([
            'visit_status_id' => VisitStatusEnum::IN_CASHIER,
        ]);
    }

    public function updateDetails(array $details)
    {
        $id = $details['id'];
        $totalCostPrice = $details['total_cost_price'];
        $totalQuantity = $details['total_quantity'];
        $totalPrice = $details['total_price'];
        $totalDiscount = $details['total_discount'];
        $totalNettPrice = $details['total_nett_price'];

        unset(
            $details['id'],
            $details['total_cost_price'],
            $details['total_quantity'],
            $details['total_price'],
            $details['total_discount'],
            $details['total_nett_price'],
        );

        Billing::find($id)->update([
            'total_cost_price' => $totalCostPrice,
            'total_quantity'   => $totalQuantity,
            'total_price'      => $totalPrice,
            'total_discount'   => $totalDiscount,
            'total_tax'        => $totalNettPrice - ($totalPrice - $totalDiscount),
            'total_nett_price' => $totalNettPrice,
        ]);

        foreach ($details as $detailId => $field) {

            $discountTypeId = $field['discount_type_id'] !== 0
                ? $field['discount_type_id']
                : null;

            $billingDetail = BillingDetail::find($detailId);
            $billingSuppliesId = $billingDetail->billing_supplies_id;
            $billingDetailQuantity = $billingDetail->quantity;
            $billingDetail->update([
                'cost_price'       => $field['cost_price'],
                'quantity'         => $field['quantity'],
                'total_price'      => $field['total_price'],
                'discount'         => $field['discount'],
                'discount_percent' => $field['discount_percent'],
                'discount_type_id' => $discountTypeId,
                'tax_percent'      => $field['tax_percent'],
                'tax_amount'       => $field['nett_price'] - ($field['cost_price'] - $field['discount']),
                'nett_price'       => $field['nett_price'],
            ]);

            // update billing supplies stock
            if (! empty($billingSuppliesId)) {
                $billingSupplies = BillingSupplies::find($billingSuppliesId);
                $billingSupplies->update([
                    'stock' => ($billingSupplies->stock + $billingDetailQuantity) - $field['quantity'],
                ]);
            }
        }
    }

    public function getAuditLog(string $billingId): array
    {
        return BillingAudit::with([
            'createdBy' => function ($query) {
                $query->select('id', 'first_name', 'middle_name', 'last_name');
            },
            'createdBy.professions',
            'createdBy.specialties',
            'auditType',
        ])
            ->select('audit_type_id', 'data', 'created_by', 'created_at')
            ->where('billing_id', $billingId)
            ->orderBy('created_at', 'desc')
            ->get()->toArray();
    }

    public function recomputeBillingTotals(string $billingId): void
    {
        $billingDetails = BillingDetail::where('billing_id', $billingId)->get();

        $totalCostPrice = 0;
        $totalQuantity = 0;
        $totalPrice = 0;
        $totalDiscount = 0;
        $totalTax = 0;
        $totalNettPrice = 0;

        foreach ($billingDetails as $billingDetail) {
            $totalCostPrice += $billingDetail->cost_price;
            $totalQuantity += $billingDetail->quantity;
            $totalPrice += $billingDetail->total_price;
            $totalDiscount += $billingDetail->discount;
            $totalTax += $billingDetail->tax_amount;
            $totalNettPrice += $billingDetail->nett_price;
        }

        Billing::where('id', $billingId)->update([
            'total_cost_price' => $totalCostPrice,
            'total_quantity'   => $totalQuantity,
            'total_price'      => $totalPrice,
            'total_discount'   => $totalDiscount,
            'total_tax'        => $totalTax,
            'total_nett_price' => $totalNettPrice,
        ]);
    }

    public function getBillingSuppliesList(
        ?string $keyword,
        ?string $status,
        string $path,
    ): array {
        $billingList = BillingSupplies::with([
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
        ]);

        $billingList = $billingList->orderBy('created_at')->paginate(50)
            ->withPath('/'.$path)->withQueryString();

        $tableData = $billingList->collect()->toArray();
        $pageData = Arr::except($billingList->toArray(), ['data']);
        $links = app(PageService::class)->limitLinks($billingList, 5);
        $pageData['links'] = $links;

        return compact(
            'tableData',
            'pageData',
        );
    }
}
