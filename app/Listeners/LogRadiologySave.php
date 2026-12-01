<?php

namespace App\Listeners;

use App\Enums\AuditTypeEnum;
use App\Events\RadiologySaved;
use App\Models\Radiology;
use App\Models\RadiologyAudit;
use Carbon\Carbon;
use Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class LogRadiologySave implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(RadiologySaved $event): void
    {
        $radiology = $event->radiology;
        $type = $event->type;
        $savedFields = $event->savedFields;
        $originalFields = $event->originalFields;

        if ($type === 'created') {
            $data = $this->created($radiology);
        } else {
            $data = $this->updated($radiology, $savedFields, $originalFields);
        }

        if (empty($data)) {
            return;
        }

        RadiologyAudit::create([
            'radiology_id' => $radiology->id,
            'audit_type_id' => $type === 'created' ? AuditTypeEnum::ADD : AuditTypeEnum::UPDATE,
            'data'          => json_encode($data),
            'created_by'    => Auth::id(),
        ]);
    }

    private function created(Radiology $radiology): array
    {
        $radiology->getAttributes();

        return [
            'title'  => 'Radiology has been added.',
            'fields' => [],
        ];
    }

    private function updated(
        Radiology $radiology,
        array $savedFields,
        array $originalFields,
    ): array {
        $fields = [];

        foreach ($savedFields as $field => $newValue) {
            $oldValue = $originalFields[$field];

            if ($radiology->hasCast($field, 'encrypted')) {
                try {
                    $newValue = Crypt::decryptString($newValue);
                } catch (DecryptException $e) {
                }
            }

            $castType = $radiology->getCasts()[$field] ?? '';
            $isDate = str_starts_with($castType, 'date') || str_starts_with($castType, 'datetime');

            if ($isDate) {
                // Safely extract the format or fall back to your default string template
                $format = str_contains($castType, ':')
                    ? explode(':', $castType, 2)[1]
                    : 'M d Y, h:i:s a';

                // Safely parse and convert values with Carbon
                if ($oldValue) {
                    $oldValue = Carbon::parse($oldValue)->format($format);
                }
                if ($newValue) {
                    $newValue = Carbon::parse($newValue)->format($format);
                }
            }

            $fields[] = [
                'field' => $field,
                'from'  => $oldValue,
                'to'    => $newValue,
            ];
        }

        return [
            'title'  => 'Radiology has been updated.',
            'fields' => $fields,
        ];
    }
}
