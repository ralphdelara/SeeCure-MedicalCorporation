<?php

namespace App\Enums;

use App\Traits\EnumTraits;

enum SpecialtyEnum: int
{
    use EnumTraits;

    case ANESTHESIOLOGIST = 1;
    case CARDIOLOGIST = 2;
    case ENT_SPECIALIST = 3;
    case ENDOCRINOLOGIST = 4;
    case FAMILY_PHYSICIAN = 5;
    case GASTROENTEROLOGIST = 6;
    case GENERAL_PRACTITIONER = 7;
    case GENERAL_SURGEON = 8;
    case GYNECOLOGIST = 9;
    case HEMATOLOGIST = 10;
    case INTERNIST = 11;
    case NEPHROLOGIST = 12;
    case OBSTETRICIAN = 13;
    case OPHTHALMOLOGIST = 14;
    case ORTHOPEDIC_SURGEON = 15;
    case PATHOLOGIST = 16;
    case PEDIATRICIAN = 17;
    case PLASTIC_SURGEON = 18;
    case PSYCHIATRIST = 19;
    case PULMONOLOGIST = 20;
    case RADIOLOGIST = 21;
    case RHEUMATOLOGIST = 22;
    case UROLOGIST = 23;

    public function description(): string
    {
        return match ($this) {
            self::ANESTHESIOLOGIST => 'Anesthesiologist',
            self::CARDIOLOGIST => 'Cardiologist',
            self::ENT_SPECIALIST => 'ENT Specialist',
            self::ENDOCRINOLOGIST => 'Endocrinologist',
            self::FAMILY_PHYSICIAN => 'Family Physician',
            self::GASTROENTEROLOGIST => 'Gastroenterologist',
            self::GENERAL_PRACTITIONER => 'General Practitioner',
            self::GENERAL_SURGEON => 'General Surgeon',
            self::GYNECOLOGIST => 'Gynecologist',
            self::HEMATOLOGIST => 'Hematologist',
            self::INTERNIST => 'Internist',
            self::NEPHROLOGIST => 'Nephrologist',
            self::OBSTETRICIAN => 'Obstetrician',
            self::OPHTHALMOLOGIST => 'Ophthalmologist',
            self::ORTHOPEDIC_SURGEON => 'Orthopedic Surgeon',
            self::PATHOLOGIST => 'Pathologist',
            self::PEDIATRICIAN => 'Pediatrician',
            self::PLASTIC_SURGEON => 'Plastic Surgeon',
            self::PSYCHIATRIST => 'Psychiatrist',
            self::PULMONOLOGIST => 'Pulmonologist',
            self::RADIOLOGIST => 'Radiologist',
            self::RHEUMATOLOGIST => 'Rheumatologist',
            self::UROLOGIST => 'Urologist',
        };
    }

    public function suffix(): ?string
    {
        return match ($this) {
            self::ENT_SPECIALIST => ', ENT',
            self::FAMILY_PHYSICIAN => ', FM',
            self::GYNECOLOGIST => ', GYNE',
            self::INTERNIST => ', IM',
            self::OBSTETRICIAN => ', OB',
            default => null,
        };
    }

    public static function toArray(): array
    {
        return array_map(fn (self $case) => [
            'id' => $case->value,
            'name' => $case->description(),
            'suffix' => $case->suffix(),
        ], self::cases());
    }
}
