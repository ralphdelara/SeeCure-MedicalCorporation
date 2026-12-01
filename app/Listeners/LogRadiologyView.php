<?php

namespace App\Listeners;

use App\Enums\AuditTypeEnum;
use App\Events\RadiologyViewed;
use App\Models\RadiologyAudit;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class LogRadiologyView implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(RadiologyViewed $event): void
    {
        $radiology = $event->radiology;
        $previousRow = RadiologyAudit::with('createdBy')->where('radiology_id', '=', $radiology->id)
            ->where('audit_type_id', '=', AuditTypeEnum::VIEW)
            ->latest('created_at')
            ->first();

        if ($previousRow) {
            $createdAt = $previousRow->created_at;
            $minutesDifference = $createdAt->diffInMinutes(now());

            // this prevents duplicate view log if same user keeps refreshing the page
            if (
                $previousRow->createdBy->id === Auth::id()
                && $minutesDifference <= 5
            ) {
                return;
            }
        }

        $data = [
            'title'  => 'Radiology details have been viewed.',
            'fields' => [],
        ];

        RadiologyAudit::create([
            'radiology_id' => $event->radiology->id,
            'audit_type_id' => AuditTypeEnum::VIEW,
            'data'          => json_encode($data),
            'created_by'    => Auth::id(),
        ]);
    }
}
