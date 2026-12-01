<?php

namespace App\Enums;

use App\Traits\EnumTraits;

enum RadiologyPackageEnum: int
{
    use EnumTraits;

    case CUSTOM = 1;

    public function description(): string
    {
        return match ($this) {
            self::CUSTOM => 'Custom',
        };
    }

    public function tests(): array
    {
        return match ($this) {
            self::CUSTOM => [],
        };
    }

    public function price(): float
    {
        return match ($this) {
            self::CUSTOM => 0,
        };
    }
}
