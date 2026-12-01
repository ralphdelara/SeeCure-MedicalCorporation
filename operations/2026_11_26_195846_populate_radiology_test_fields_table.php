<?php

use App\Enums\RadiologyTestEnum;
use App\Models\RadiologyTestField;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asynchronously.
     */
    protected bool $async = false;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        $array = [];

        foreach (RadiologyTestEnum::cases() as $testCase) {
            foreach ($testCase->testFields() as $fieldCase) {
                $array[] = [
                    'radiology_test_id'  => $testCase->value,
                    'radiology_field_id' => $fieldCase->value,
                ];
            }
        }

        RadiologyTestField::fillAndInsert($array);
    }
};
