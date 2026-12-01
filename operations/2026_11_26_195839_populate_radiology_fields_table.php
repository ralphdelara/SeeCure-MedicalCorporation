<?php

use App\Enums\RadiologyFieldEnum;
use App\Models\RadiologyField;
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

        foreach (RadiologyFieldEnum::cases() as $fieldCase) {
            $array[] = [
                'name'                    => $fieldCase->description(),
                'field_type'              => $fieldCase->fieldType(),
            ];
        }

        RadiologyField::fillAndInsert($array);
    }
};
