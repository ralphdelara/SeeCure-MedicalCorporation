<?php

namespace App\Enums;

use App\Traits\EnumTraits;

enum RadiologyTestEnum: int
{
    use EnumTraits;
    // ABDOMEN & GENERAL UTZ
    case HBT = 1;
    case HBT_PLUS_PANCREAS = 2;
    case KUB = 3;
    case KUB_PLUS_PROSTATE = 4;
    case KUB_PLUS_PROSTATE_PREVOID_POSTVOID = 5;
    case UPPER_ABDOMEN = 6;
    case WHOLE_ABDOMEN = 7;
    case WHOLE_ABDOMEN_PLUS_PREVOID_POSTVOID = 8;
    case ONE_ORGAN = 9;
    case SOFT_TISSUE = 10;
    case PROSTATE = 11;

    // WOMEN'S HEALTH ULTRASOUND
    case AMNIOTIC_FLUID = 12;
    case TRANSAB_PELVIC_SINGLE = 13;
    case TRANSAB_PELVIC_TWINS = 14;
    case TRANSVAGINAL_UTZ = 15;
    case TRANSRECTAL_UTZ = 16;
    case NON_PREGNANT_PELVIC_UTZ = 17;

    // OTHER ULTRASOUND
    case BREAST_UTZ = 18;
    case CRANIAL = 19;
    case NECK_THYROID_OR_PAROTID = 20;
    case SCROTAL_UTZ = 21;
    case INGUINOSCROTAL = 22;
    case CHEST_UTZ = 23;
    case CHEST_UTZ_WITH_MAPPING = 24;

    public function description(): string
    {
        return match ($this) {
            // ABDOMEN & GENERAL UTZ
            self::HBT => 'HBT',
            self::HBT_PLUS_PANCREAS => 'HBT + Pancreas',
            self::KUB => 'KUB',
            self::KUB_PLUS_PROSTATE => 'KUB + Prostate',
            self::KUB_PLUS_PROSTATE_PREVOID_POSTVOID => 'KUB + Prostate + Prevoid/Postvoid',
            self::UPPER_ABDOMEN => 'Upper Abdomen',
            self::WHOLE_ABDOMEN => 'Whole Abdomen',
            self::WHOLE_ABDOMEN_PLUS_PREVOID_POSTVOID => 'Whole Abdomen + Prevoid/Postvoid',
            self::ONE_ORGAN => 'One Organ',
            self::SOFT_TISSUE => 'Soft Tissue',
            self::PROSTATE => 'Prostate',

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID => 'Amniotic Fluid',
            self::TRANSAB_PELVIC_SINGLE => 'Transabdominal Pelvic (Single)',
            self::TRANSAB_PELVIC_TWINS => 'Transabdominal Pelvic (Twins)',
            self::TRANSVAGINAL_UTZ => 'Transvaginal UTZ',
            self::TRANSRECTAL_UTZ => 'Transrectal UTZ',
            self::NON_PREGNANT_PELVIC_UTZ => 'Non-Pregnant Pelvic UTZ',

            // OTHER ULTRASOUND
            self::BREAST_UTZ => 'Breast UTZ',
            self::CRANIAL => 'Cranial',
            self::NECK_THYROID_OR_PAROTID => 'Neck / Thyroid / Parotid',
            self::SCROTAL_UTZ => 'Scrotal UTZ',
            self::INGUINOSCROTAL => 'Inguinoscrotal',
            self::CHEST_UTZ => 'Chest UTZ',
            self::CHEST_UTZ_WITH_MAPPING => 'Chest UTZ with Mapping',
        };
    }

    public function price(): float
    {
        return match ($this) {
            // ABDOMEN & GENERAL UTZ
            self::HBT => 1100,
            self::HBT_PLUS_PANCREAS => 1300,
            self::KUB => 1200,
            self::KUB_PLUS_PROSTATE => 1400,
            self::KUB_PLUS_PROSTATE_PREVOID_POSTVOID => 1500,
            self::UPPER_ABDOMEN => 1200,
            self::WHOLE_ABDOMEN => 1900,
            self::WHOLE_ABDOMEN_PLUS_PREVOID_POSTVOID => 2100,
            self::ONE_ORGAN => 1100,
            self::SOFT_TISSUE => 1200,
            self::PROSTATE => 1200,

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID => 900,
            self::TRANSAB_PELVIC_SINGLE => 1300,
            self::TRANSAB_PELVIC_TWINS => 1700,
            self::TRANSVAGINAL_UTZ => 1350,
            self::TRANSRECTAL_UTZ => 1800,
            self::NON_PREGNANT_PELVIC_UTZ => 1200,

            // OTHER ULTRASOUND
            self::BREAST_UTZ => 1500,
            self::CRANIAL => 1600,
            self::NECK_THYROID_OR_PAROTID => 1700,
            self::SCROTAL_UTZ => 1500,
            self::INGUINOSCROTAL => 1700,
            self::CHEST_UTZ => 1500,
            self::CHEST_UTZ_WITH_MAPPING => 2000,
        };
    }

    public function testFields(): array
    {
        return match ($this) {
            // ABDOMEN & GENERAL UTZ
            self::HBT => [
                RadiologyFieldEnum::HBT_LABEL,
                RadiologyFieldEnum::HBT_FINDINGS,
                RadiologyFieldEnum::HBT_IMPRESSIONS,
            ],
            self::HBT_PLUS_PANCREAS => [
                RadiologyFieldEnum::HBT_LABEL,
                RadiologyFieldEnum::HBT_FINDINGS,
                RadiologyFieldEnum::HBT_IMPRESSIONS,
                RadiologyFieldEnum::PANCREAS_LABEL,
                RadiologyFieldEnum::PANCREAS_FINDINGS,
                RadiologyFieldEnum::PANCREAS_IMPRESSIONS,
            ],
            self::KUB => [
                RadiologyFieldEnum::KUB_LABEL,
                RadiologyFieldEnum::KUB_FINDINGS,
                RadiologyFieldEnum::KUB_IMPRESSIONS,
            ],
            self::KUB_PLUS_PROSTATE => [
                RadiologyFieldEnum::KUB_LABEL,
                RadiologyFieldEnum::KUB_FINDINGS,
                RadiologyFieldEnum::KUB_IMPRESSIONS,
                RadiologyFieldEnum::PROSTATE_LABEL,
                RadiologyFieldEnum::PROSTATE_FINDINGS,
                RadiologyFieldEnum::PROSTATE_IMPRESSIONS,
            ],
            self::KUB_PLUS_PROSTATE_PREVOID_POSTVOID => [
                RadiologyFieldEnum::KUB_LABEL,
                RadiologyFieldEnum::KUB_FINDINGS,
                RadiologyFieldEnum::KUB_IMPRESSIONS,
                RadiologyFieldEnum::PROSTATE_LABEL,
                RadiologyFieldEnum::PROSTATE_FINDINGS,
                RadiologyFieldEnum::PROSTATE_IMPRESSIONS,
                RadiologyFieldEnum::PREVOID_POSTVOID_LABEL,
                RadiologyFieldEnum::PREVOID_POSTVOID_FINDINGS,
                RadiologyFieldEnum::PREVOID_POSTVOID_IMPRESSIONS,
            ],
            self::UPPER_ABDOMEN => [
                RadiologyFieldEnum::UPPER_ABDOMEN_LABEL,
                RadiologyFieldEnum::UPPER_ABDOMEN_FINDINGS,
                RadiologyFieldEnum::UPPER_ABDOMEN_IMPRESSIONS,
            ],
            self::WHOLE_ABDOMEN => [
                RadiologyFieldEnum::WHOLE_ABDOMEN_LABEL,
                RadiologyFieldEnum::WHOLE_ABDOMEN_FINDINGS,
                RadiologyFieldEnum::WHOLE_ABDOMEN_IMPRESSIONS,
            ],
            self::WHOLE_ABDOMEN_PLUS_PREVOID_POSTVOID => [
                RadiologyFieldEnum::WHOLE_ABDOMEN_LABEL,
                RadiologyFieldEnum::WHOLE_ABDOMEN_FINDINGS,
                RadiologyFieldEnum::WHOLE_ABDOMEN_IMPRESSIONS,
                RadiologyFieldEnum::PREVOID_POSTVOID_LABEL,
                RadiologyFieldEnum::PREVOID_POSTVOID_FINDINGS,
                RadiologyFieldEnum::PREVOID_POSTVOID_IMPRESSIONS,
            ],
            self::ONE_ORGAN => [
                RadiologyFieldEnum::ONE_ORGAN_LABEL,
                RadiologyFieldEnum::ONE_ORGAN_FINDINGS,
                RadiologyFieldEnum::ONE_ORGAN_IMPRESSIONS,
            ],
            self::SOFT_TISSUE => [
                RadiologyFieldEnum::SOFT_TISSUE_LABEL,
                RadiologyFieldEnum::SOFT_TISSUE_FINDINGS,
                RadiologyFieldEnum::SOFT_TISSUE_IMPRESSIONS,
            ],
            self::PROSTATE => [
                RadiologyFieldEnum::PROSTATE_LABEL,
                RadiologyFieldEnum::PROSTATE_FINDINGS,
                RadiologyFieldEnum::PROSTATE_IMPRESSIONS,
            ],

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID => [
                RadiologyFieldEnum::AMNIOTIC_FLUID_LABEL,
                RadiologyFieldEnum::AMNIOTIC_FLUID_FINDINGS,
                RadiologyFieldEnum::AMNIOTIC_FLUID_IMPRESSIONS,
            ],
            self::TRANSAB_PELVIC_SINGLE => [
                RadiologyFieldEnum::TRANSAB_PELVIC_SINGLE_LABEL,
                RadiologyFieldEnum::TRANSAB_PELVIC_SINGLE_FINDINGS,
                RadiologyFieldEnum::TRANSAB_PELVIC_SINGLE_IMPRESSIONS,
            ],
            self::TRANSAB_PELVIC_TWINS => [
                RadiologyFieldEnum::TRANSAB_PELVIC_TWINS_LABEL,
                RadiologyFieldEnum::TRANSAB_PELVIC_TWINS_FINDINGS,
                RadiologyFieldEnum::TRANSAB_PELVIC_TWINS_IMPRESSIONS,
            ],
            self::TRANSVAGINAL_UTZ => [
                RadiologyFieldEnum::TRANSVAGINAL_UTZ_LABEL,
                RadiologyFieldEnum::TRANSVAGINAL_UTZ_FINDINGS,
                RadiologyFieldEnum::TRANSVAGINAL_UTZ_IMPRESSIONS,
            ],
            self::TRANSRECTAL_UTZ => [
                RadiologyFieldEnum::TRANSRECTAL_UTZ_LABEL,
                RadiologyFieldEnum::TRANSRECTAL_UTZ_FINDINGS,
                RadiologyFieldEnum::TRANSRECTAL_UTZ_IMPRESSIONS,
            ],
            self::NON_PREGNANT_PELVIC_UTZ => [
                RadiologyFieldEnum::NON_PREGNANT_PELVIC_UTZ_LABEL,
                RadiologyFieldEnum::NON_PREGNANT_PELVIC_UTZ_FINDINGS,
                RadiologyFieldEnum::NON_PREGNANT_PELVIC_UTZ_IMPRESSIONS,
            ],

            // OTHER ULTRASOUND
            self::BREAST_UTZ => [
                RadiologyFieldEnum::BREAST_UTZ_LABEL,
                RadiologyFieldEnum::BREAST_UTZ_LEFT_BREAST,
                RadiologyFieldEnum::BREAST_UTZ_RIGHT_BREAST,
                RadiologyFieldEnum::BREAST_UTZ_IMPRESSIONS,
            ],
            self::CRANIAL => [
                RadiologyFieldEnum::CRANIAL_LABEL,
                RadiologyFieldEnum::CRANIAL_FINDINGS,
                RadiologyFieldEnum::CRANIAL_IMPRESSIONS,
            ],
            self::NECK_THYROID_OR_PAROTID => [
                RadiologyFieldEnum::NECK_THYROID_OR_PAROTID_LABEL,
                RadiologyFieldEnum::NECK_THYROID_OR_PAROTID_FINDINGS,
                RadiologyFieldEnum::NECK_THYROID_OR_PAROTID_IMPRESSIONS,
            ],
            self::SCROTAL_UTZ => [
                RadiologyFieldEnum::SCROTAL_UTZ_LABEL,
                RadiologyFieldEnum::SCROTAL_UTZ_FINDINGS,
                RadiologyFieldEnum::SCROTAL_UTZ_IMPRESSIONS,
            ],
            self::INGUINOSCROTAL => [
                RadiologyFieldEnum::INGUINOSCROTAL_LABEL,
                RadiologyFieldEnum::INGUINOSCROTAL_FINDINGS,
                RadiologyFieldEnum::INGUINOSCROTAL_IMPRESSIONS,
            ],
            self::CHEST_UTZ => [
                RadiologyFieldEnum::CHEST_UTZ_LABEL,
                RadiologyFieldEnum::CHEST_UTZ_FINDINGS,
                RadiologyFieldEnum::CHEST_UTZ_IMPRESSIONS,
            ],
            self::CHEST_UTZ_WITH_MAPPING => [
                RadiologyFieldEnum::CHEST_UTZ_LABEL,
                RadiologyFieldEnum::CHEST_UTZ_FINDINGS,
                RadiologyFieldEnum::CHEST_UTZ_IMPRESSIONS,
                RadiologyFieldEnum::MAPPING_LABEL,
                RadiologyFieldEnum::MAPPING_FINDINGS,
                RadiologyFieldEnum::MAPPING_IMPRESSIONS,
            ],
        };
    }

    public function type(): RadiologyTypeEnum
    {
        return match ($this) {
            // ABDOMEN & GENERAL UTZ
            self::HBT => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::HBT_PLUS_PANCREAS => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::KUB => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::KUB_PLUS_PROSTATE => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::KUB_PLUS_PROSTATE_PREVOID_POSTVOID => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::UPPER_ABDOMEN => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::WHOLE_ABDOMEN => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::WHOLE_ABDOMEN_PLUS_PREVOID_POSTVOID => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::ONE_ORGAN => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::SOFT_TISSUE => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,
            self::PROSTATE => RadiologyTypeEnum::ABDOMEN_AND_GENERAL_UTZ,

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,
            self::TRANSAB_PELVIC_SINGLE => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,
            self::TRANSAB_PELVIC_TWINS => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,
            self::TRANSVAGINAL_UTZ => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,
            self::TRANSRECTAL_UTZ => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,
            self::NON_PREGNANT_PELVIC_UTZ => RadiologyTypeEnum::WOMENS_HEALTH_ULTRASOUND,

            // OTHER ULTRASOUND
            self::BREAST_UTZ => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::CRANIAL => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::NECK_THYROID_OR_PAROTID => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::SCROTAL_UTZ => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::INGUINOSCROTAL => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::CHEST_UTZ => RadiologyTypeEnum::OTHER_ULTRASOUND,
            self::CHEST_UTZ_WITH_MAPPING => RadiologyTypeEnum::OTHER_ULTRASOUND,
        };
    }
}
