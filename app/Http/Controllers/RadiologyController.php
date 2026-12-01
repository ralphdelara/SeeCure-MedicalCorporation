<?php

namespace App\Http\Controllers;

use App\Enums\PositionEnum;
use App\Models\Radiology;
use App\Models\User;
use App\Services\RadiologyService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RadiologyController extends Controller
{
    public function getRadiologyList(Request $request, ?string $status = null): Response
    {
        $formOptions = app(RadiologyService::class)->getRadiologyFormOptions();
        $radiologyList = app(RadiologyService::class)->getRadiologyList(
            $request->keyword,
            $status,
            $request->path(),
        );

        return Inertia::render('radiology/index', compact(
            'formOptions',
            'radiologyList',
        ));
    }

    public function getTests(string $id): array
    {
        return app(RadiologyService::class)->getTests($id);
    }

    public function addOrUpdateRadiology(Request $request): void {}

    public function getRadiologyDetails(string $id): Response
    {
        $radiologyDetails = app(RadiologyService::class)->getRadiologyDetails($id);
        $patientDetails = $radiologyDetails['visit']['patient'];

        $staffOptionsArr = User::with('professions', 'specialties')
            ->whereHas('positions', function ($query) {
                $query->whereIn('position_id', [
                    PositionEnum::MEDICAL_TECHNOLOGIST,
                    PositionEnum::MEDICAL_TECHNOLOGIST_SUPERVISOR,
                ]);
            })->get()->toArray();

        $staffOptions = array_map(fn ($item) => [
            'id'   => $item['id'],
            'name' => $item['full_name'],
        ], $staffOptionsArr);

        return Inertia::render('radiology/details/index', compact(
            'radiologyDetails',
            'patientDetails',
            'staffOptions',
        ));
    }

    public function deleteRadiology(string $id): void
    {
        Radiology::destroy($id);
    }

    public function updateDetails(Request $request): void
    {
        $details = $request->all();

        app(RadiologyService::class)->updateDetails($details);
    }

    public function getAuditLog(string $id): array
    {
        return app(RadiologyService::class)->getAuditLog($id);
    }

    public function completeRadiology(string $id): void
    {
        app(RadiologyService::class)->completeRadiology($id);
    }
}
