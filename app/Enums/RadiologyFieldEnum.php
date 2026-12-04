<?php

namespace App\Enums;

use App\Traits\EnumTraits;

enum RadiologyFieldEnum: int
{
    use EnumTraits;

    // ABDOMINAL & GENERAL ULTRASOUND
    case HBT_LABEL = 1;
    case HBT_FINDINGS = 2;
    case HBT_IMPRESSIONS = 3;

    case PANCREAS_LABEL = 4;
    case PANCREAS_FINDINGS = 5;
    case PANCREAS_IMPRESSIONS = 6;

    case KUB_LABEL = 7;
    case KUB_FINDINGS = 8;
    case KUB_IMPRESSIONS = 9;

    case PROSTATE_LABEL = 10;
    case PROSTATE_FINDINGS = 11;
    case PROSTATE_IMPRESSIONS = 12;

    case PREVOID_POSTVOID_LABEL = 13;
    case PREVOID_POSTVOID_FINDINGS = 14;
    case PREVOID_POSTVOID_IMPRESSIONS = 15;

    case UPPER_ABDOMEN_LABEL = 16;
    case UPPER_ABDOMEN_FINDINGS = 17;
    case UPPER_ABDOMEN_IMPRESSIONS = 18;

    case WHOLE_ABDOMEN_LABEL = 19;
    case WHOLE_ABDOMEN_FINDINGS = 20;
    case WHOLE_ABDOMEN_IMPRESSIONS = 21;

    case ONE_ORGAN_LABEL = 22;
    case ONE_ORGAN_FINDINGS = 23;
    case ONE_ORGAN_IMPRESSIONS = 24;

    case SOFT_TISSUE_LABEL = 25;
    case SOFT_TISSUE_FINDINGS = 26;
    case SOFT_TISSUE_IMPRESSIONS = 27;

    // WOMEN'S HEALTH ULTRASOUND
    case AMNIOTIC_FLUID_LABEL = 28;
    case AMNIOTIC_FLUID_FINDINGS = 29;
    case AMNIOTIC_FLUID_IMPRESSIONS = 30;

    case TRANSAB_PELVIC_SINGLE_LABEL = 31;
    case TRANSAB_PELVIC_SINGLE_FINDINGS = 32;
    case TRANSAB_PELVIC_SINGLE_IMPRESSIONS = 33;

    case TRANSAB_PELVIC_TWINS_LABEL = 34;
    case TRANSAB_PELVIC_TWINS_FINDINGS = 35;
    case TRANSAB_PELVIC_TWINS_IMPRESSIONS = 36;

    case TRANSVAGINAL_UTZ_LABEL = 37;
    case TRANSVAGINAL_UTZ_FINDINGS = 38;
    case TRANSVAGINAL_UTZ_IMPRESSIONS = 39;

    case TRANSRECTAL_UTZ_LABEL = 40;
    case TRANSRECTAL_UTZ_FINDINGS = 41;
    case TRANSRECTAL_UTZ_IMPRESSIONS = 42;

    case NON_PREGNANT_PELVIC_UTZ_LABEL = 43;
    case NON_PREGNANT_PELVIC_UTZ_FINDINGS = 44;
    case NON_PREGNANT_PELVIC_UTZ_IMPRESSIONS = 45;

    // OTHER ULTRASOUND
    case BREAST_UTZ_LABEL = 46;
    case BREAST_UTZ_LEFT_BREAST = 47;
    case BREAST_UTZ_RIGHT_BREAST = 48;
    case BREAST_UTZ_IMPRESSIONS = 49;

    case CRANIAL_LABEL = 50;
    case CRANIAL_FINDINGS = 51;
    case CRANIAL_IMPRESSIONS = 52;

    case NECK_THYROID_OR_PAROTID_LABEL = 53;
    case NECK_THYROID_OR_PAROTID_FINDINGS = 54;
    case NECK_THYROID_OR_PAROTID_IMPRESSIONS = 55;

    case SCROTAL_UTZ_LABEL = 56;
    case SCROTAL_UTZ_FINDINGS = 57;
    case SCROTAL_UTZ_IMPRESSIONS = 58;

    case INGUINOSCROTAL_LABEL = 59;
    case INGUINOSCROTAL_FINDINGS = 60;
    case INGUINOSCROTAL_IMPRESSIONS = 61;

    case CHEST_UTZ_LABEL = 62;
    case CHEST_UTZ_FINDINGS = 63;
    case CHEST_UTZ_IMPRESSIONS = 64;

    case MAPPING_LABEL = 65;
    case MAPPING_FINDINGS = 66;
    case MAPPING_IMPRESSIONS = 67;
    
    public function description(): string
    {
        return match ($this) {
            // ABDOMINAL & GENERAL ULTRASOUND
            self::HBT_LABEL => 'HBT',
            self::HBT_FINDINGS => 'Findings',
            self::HBT_IMPRESSIONS => 'Impressions',

            self::PANCREAS_LABEL => 'Pancreas',
            self::PANCREAS_FINDINGS => 'Findings',
            self::PANCREAS_IMPRESSIONS => 'Impressions',

            self::KUB_LABEL => 'KUB',
            self::KUB_FINDINGS => 'Findings',
            self::KUB_IMPRESSIONS => 'Impressions',

            self::PROSTATE_LABEL => 'Prostate',
            self::PROSTATE_FINDINGS => 'Findings',
            self::PROSTATE_IMPRESSIONS => 'Impressions',

            self::PREVOID_POSTVOID_LABEL => 'Prevoid/Postvoid',
            self::PREVOID_POSTVOID_FINDINGS => 'Findings',
            self::PREVOID_POSTVOID_IMPRESSIONS => 'Impressions',

            self::UPPER_ABDOMEN_LABEL => 'Upper Abdomen',
            self::UPPER_ABDOMEN_FINDINGS => 'Findings',
            self::UPPER_ABDOMEN_IMPRESSIONS => 'Impressions',

            self::WHOLE_ABDOMEN_LABEL => 'Whole Abdomen',
            self::WHOLE_ABDOMEN_FINDINGS => 'Findings',
            self::WHOLE_ABDOMEN_IMPRESSIONS => 'Impressions',

            self::ONE_ORGAN_LABEL => 'One Organ',
            self::ONE_ORGAN_FINDINGS => 'Findings',
            self::ONE_ORGAN_IMPRESSIONS => 'Impressions',

            self::SOFT_TISSUE_LABEL => 'Soft Tissue',
            self::SOFT_TISSUE_FINDINGS => 'Findings',
            self::SOFT_TISSUE_IMPRESSIONS => 'Impressions',

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID_LABEL => 'Amniotic Fluid',
            self::AMNIOTIC_FLUID_FINDINGS => 'Findings',
            self::AMNIOTIC_FLUID_IMPRESSIONS => 'Impressions',

            self::TRANSAB_PELVIC_SINGLE_LABEL => 'Transabdominal Pelvic (Single)',
            self::TRANSAB_PELVIC_SINGLE_FINDINGS => 'Findings',
            self::TRANSAB_PELVIC_SINGLE_IMPRESSIONS => 'Impressions',

            self::TRANSAB_PELVIC_TWINS_LABEL => 'Transabdominal Pelvic (Twins)',
            self::TRANSAB_PELVIC_TWINS_FINDINGS => 'Findings',
            self::TRANSAB_PELVIC_TWINS_IMPRESSIONS => 'Impressions',

            self::TRANSVAGINAL_UTZ_LABEL => 'Transvaginal UTZ',
            self::TRANSVAGINAL_UTZ_FINDINGS => 'Findings',
            self::TRANSVAGINAL_UTZ_IMPRESSIONS => 'Impressions',

            self::TRANSRECTAL_UTZ_LABEL => 'Transrectal UTZ',
            self::TRANSRECTAL_UTZ_FINDINGS => 'Findings',
            self::TRANSRECTAL_UTZ_IMPRESSIONS => 'Impressions',

            self::NON_PREGNANT_PELVIC_UTZ_LABEL => 'Non-Pregnant Pelvic UTZ',
            self::NON_PREGNANT_PELVIC_UTZ_FINDINGS => 'Findings',
            self::NON_PREGNANT_PELVIC_UTZ_IMPRESSIONS => 'Impressions',

            // OTHER ULTRASOUND
            self::BREAST_UTZ_LABEL => 'Breast UTZ',
            self::BREAST_UTZ_LEFT_BREAST => 'Left Breast',
            self::BREAST_UTZ_RIGHT_BREAST => 'Right Breast',
            self::BREAST_UTZ_IMPRESSIONS => 'Impressions',

            self::CRANIAL_LABEL => 'Cranial',
            self::CRANIAL_FINDINGS => 'Findings',
            self::CRANIAL_IMPRESSIONS => 'Impressions',

            self::NECK_THYROID_OR_PAROTID_LABEL => 'Neck / Thyroid / Parotid',
            self::NECK_THYROID_OR_PAROTID_FINDINGS => 'Findings',
            self::NECK_THYROID_OR_PAROTID_IMPRESSIONS => 'Impressions',

            self::SCROTAL_UTZ_LABEL => 'Scrotal UTZ',
            self::SCROTAL_UTZ_FINDINGS => 'Findings',
            self::SCROTAL_UTZ_IMPRESSIONS => 'Impressions',

            self::INGUINOSCROTAL_LABEL => 'Inguinoscrotal',
            self::INGUINOSCROTAL_FINDINGS => 'Findings',
            self::INGUINOSCROTAL_IMPRESSIONS => 'Impressions',

            self::CHEST_UTZ_LABEL => 'Chest UTZ',
            self::CHEST_UTZ_FINDINGS => 'Findings',
            self::CHEST_UTZ_IMPRESSIONS => 'Impressions',

            self::MAPPING_LABEL => 'Mapping',
            self::MAPPING_FINDINGS => 'Findings',
            self::MAPPING_IMPRESSIONS => 'Impressions',
        };
    }

    public function fieldType(): string
    {
        return match ($this) {
            // ABDOMINAL & GENERAL ULTRASOUND
            self::HBT_LABEL => 'label',
            self::HBT_FINDINGS => 'text',
            self::HBT_IMPRESSIONS => 'text',

            self::PANCREAS_LABEL => 'label',
            self::PANCREAS_FINDINGS => 'text',
            self::PANCREAS_IMPRESSIONS => 'text',

            self::KUB_LABEL => 'label',
            self::KUB_FINDINGS => 'text',
            self::KUB_IMPRESSIONS => 'text',

            self::PROSTATE_LABEL => 'label',
            self::PROSTATE_FINDINGS => 'text',
            self::PROSTATE_IMPRESSIONS => 'text',

            self::PREVOID_POSTVOID_LABEL => 'label',
            self::PREVOID_POSTVOID_FINDINGS => 'text',
            self::PREVOID_POSTVOID_IMPRESSIONS => 'text',

            self::UPPER_ABDOMEN_LABEL => 'label',
            self::UPPER_ABDOMEN_FINDINGS => 'text',
            self::UPPER_ABDOMEN_IMPRESSIONS => 'text',

            self::WHOLE_ABDOMEN_LABEL => 'label',
            self::WHOLE_ABDOMEN_FINDINGS => 'text',
            self::WHOLE_ABDOMEN_IMPRESSIONS => 'text',

            self::ONE_ORGAN_LABEL => 'label',
            self::ONE_ORGAN_FINDINGS => 'text',
            self::ONE_ORGAN_IMPRESSIONS => 'text',

            self::SOFT_TISSUE_LABEL => 'label',
            self::SOFT_TISSUE_FINDINGS => 'text',
            self::SOFT_TISSUE_IMPRESSIONS => 'text',

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID_LABEL => 'label',
            self::AMNIOTIC_FLUID_FINDINGS => 'text',
            self::AMNIOTIC_FLUID_IMPRESSIONS => 'text',

            self::TRANSAB_PELVIC_SINGLE_LABEL => 'label',
            self::TRANSAB_PELVIC_SINGLE_FINDINGS => 'text',
            self::TRANSAB_PELVIC_SINGLE_IMPRESSIONS => 'text',

            self::TRANSAB_PELVIC_TWINS_LABEL => 'label',
            self::TRANSAB_PELVIC_TWINS_FINDINGS => 'text',
            self::TRANSAB_PELVIC_TWINS_IMPRESSIONS => 'text',

            self::TRANSVAGINAL_UTZ_LABEL => 'label',
            self::TRANSVAGINAL_UTZ_FINDINGS => 'text',
            self::TRANSVAGINAL_UTZ_IMPRESSIONS => 'text',

            self::TRANSRECTAL_UTZ_LABEL => 'label',
            self::TRANSRECTAL_UTZ_FINDINGS => 'text',
            self::TRANSRECTAL_UTZ_IMPRESSIONS => 'text',

            self::NON_PREGNANT_PELVIC_UTZ_LABEL => 'label',
            self::NON_PREGNANT_PELVIC_UTZ_FINDINGS => 'text',
            self::NON_PREGNANT_PELVIC_UTZ_IMPRESSIONS => 'text',

            // OTHER ULTRASOUND
            self::BREAST_UTZ_LABEL => 'label',
            self::BREAST_UTZ_LEFT_BREAST => 'text',
            self::BREAST_UTZ_RIGHT_BREAST => 'text',
            self::BREAST_UTZ_IMPRESSIONS => 'text',

            self::CRANIAL_LABEL => 'label',
            self::CRANIAL_FINDINGS => 'text',
            self::CRANIAL_IMPRESSIONS => 'text',

            self::NECK_THYROID_OR_PAROTID_LABEL => 'label',
            self::NECK_THYROID_OR_PAROTID_FINDINGS => 'text',
            self::NECK_THYROID_OR_PAROTID_IMPRESSIONS => 'text',

            self::SCROTAL_UTZ_LABEL => 'label',
            self::SCROTAL_UTZ_FINDINGS => 'text',
            self::SCROTAL_UTZ_IMPRESSIONS => 'text',

            self::INGUINOSCROTAL_LABEL => 'label',
            self::INGUINOSCROTAL_FINDINGS => 'text',
            self::INGUINOSCROTAL_IMPRESSIONS => 'text',

            self::CHEST_UTZ_LABEL => 'label',
            self::CHEST_UTZ_FINDINGS => 'text',
            self::CHEST_UTZ_IMPRESSIONS => 'text',

            self::MAPPING_LABEL => 'label',
            self::MAPPING_FINDINGS => 'text',
            self::MAPPING_IMPRESSIONS => 'text',
        };
    }

    public function labels(): string
    {
        return match ($this) {
            // ABDOMINAL & GENERAL ULTRASOUND
            self::HBT_LABEL => RadiologyTestEnum::HBT->description(),
            self::HBT_FINDINGS => RadiologyTestEnum::HBT->description(),
            self::HBT_IMPRESSIONS => RadiologyTestEnum::HBT->description(),

            self::PANCREAS_LABEL => RadiologyTestEnum::PANCREAS->description(),
            self::PANCREAS_FINDINGS => RadiologyTestEnum::PANCREAS->description(),
            self::PANCREAS_IMPRESSIONS => RadiologyTestEnum::PANCREAS->description(),

            self::KUB_LABEL => RadiologyTestEnum::KUB->description(),
            self::KUB_FINDINGS => RadiologyTestEnum::KUB->description(),
            self::KUB_IMPRESSIONS => RadiologyTestEnum::KUB->description(),

            self::PROSTATE_LABEL => RadiologyTestEnum::PROSTATE->description(),
            self::PROSTATE_FINDINGS => RadiologyTestEnum::PROSTATE->description(),
            self::PROSTATE_IMPRESSIONS => RadiologyTestEnum::PROSTATE->description(),

            self::PREVOID_POSTVOID_LABEL => RadiologyTestEnum::PREVOID_POSTVOID->description(),
            self::PREVOID_POSTVOID_FINDINGS => RadiologyTestEnum::PREVOID_POSTVOID->description(),
            self::PREVOID_POSTVOID_IMPRESSIONS => RadiologyTestEnum::PREVOID_POSTVOID->description(),

            self::UPPER_ABDOMEN_LABEL => RadiologyTestEnum::UPPER_ABDOMEN->description(),
            self::UPPER_ABDOMEN_FINDINGS => RadiologyTestEnum::UPPER_ABDOMEN->description(),
            self::UPPER_ABDOMEN_IMPRESSIONS => RadiologyTestEnum::UPPER_ABDOMEN->description(),

            self::WHOLE_ABDOMEN_LABEL => RadiologyTestEnum::WHOLE_ABDOMEN->description(),
            self::WHOLE_ABDOMEN_FINDINGS => RadiologyTestEnum::WHOLE_ABDOMEN->description(),
            self::WHOLE_ABDOMEN_IMPRESSIONS => RadiologyTestEnum::WHOLE_ABDOMEN->description(),

            self::ONE_ORGAN_LABEL => RadiologyTestEnum::ONE_ORGAN->description(),
            self::ONE_ORGAN_FINDINGS => RadiologyTestEnum::ONE_ORGAN->description(),
            self::ONE_ORGAN_IMPRESSIONS => RadiologyTestEnum::ONE_ORGAN->description(),

            self::SOFT_TISSUE_LABEL => RadiologyTestEnum::SOFT_TISSUE->description(),
            self::SOFT_TISSUE_FINDINGS => RadiologyTestEnum::SOFT_TISSUE->description(),
            self::SOFT_TISSUE_IMPRESSIONS => RadiologyTestEnum::SOFT_TISSUE->description(),

            // WOMEN'S HEALTH ULTRASOUND
            self::AMNIOTIC_FLUID_LABEL => RadiologyTestEnum::AMNIOTIC_FLUID->description(),
            self::AMNIOTIC_FLUID_FINDINGS => RadiologyTestEnum::AMNIOTIC_FLUID->description(),
            self::AMNIOTIC_FLUID_IMPRESSIONS => RadiologyTestEnum::AMNIOTIC_FLUID->description(),

            self::TRANSAB_PELVIC_SINGLE_LABEL => RadiologyTestEnum::TRANSAB_PELVIC_SINGLE->description(),
            self::TRANSAB_PELVIC_SINGLE_FINDINGS => RadiologyTestEnum::TRANSAB_PELVIC_SINGLE->description(),
            self::TRANSAB_PELVIC_SINGLE_IMPRESSIONS => RadiologyTestEnum::TRANSAB_PELVIC_SINGLE->description(),

            self::TRANSAB_PELVIC_TWINS_LABEL => RadiologyTestEnum::TRANSAB_PELVIC_TWINS->description(),
            self::TRANSAB_PELVIC_TWINS_FINDINGS => RadiologyTestEnum::TRANSAB_PELVIC_TWINS->description(),
            self::TRANSAB_PELVIC_TWINS_IMPRESSIONS => RadiologyTestEnum::TRANSAB_PELVIC_TWINS->description(),

            self::TRANSVAGINAL_UTZ_LABEL => RadiologyTestEnum::TRANSVAGINAL_UTZ->description(),
            self::TRANSVAGINAL_UTZ_FINDINGS => RadiologyTestEnum::TRANSVAGINAL_UTZ->description(),
            self::TRANSVAGINAL_UTZ_IMPRESSIONS => RadiologyTestEnum::TRANSVAGINAL_UTZ->description(),

            self::TRANSRECTAL_UTZ_LABEL => RadiologyTestEnum::TRANSRECTAL_UTZ->description(),
            self::TRANSRECTAL_UTZ_FINDINGS => RadiologyTestEnum::TRANSRECTAL_UTZ->description(),
            self::TRANSRECTAL_UTZ_IMPRESSIONS => RadiologyTestEnum::TRANSRECTAL_UTZ->description(),

            self::NON_PREGNANT_PELVIC_UTZ_LABEL => RadiologyTestEnum::NON_PREGNANT_PELVIC_UTZ->description(),
            self::NON_PREGNANT_PELVIC_UTZ_FINDINGS => RadiologyTestEnum::NON_PREGNANT_PELVIC_UTZ->description(),
            self::NON_PREGNANT_PELVIC_UTZ_IMPRESSIONS => RadiologyTestEnum::NON_PREGNANT_PELVIC_UTZ->description(),

            // OTHER ULTRASOUND
            self::BREAST_UTZ_LABEL => RadiologyTestEnum::BREAST_UTZ->description(),
            self::BREAST_UTZ_LEFT_BREAST => RadiologyTestEnum::BREAST_UTZ->description(),
            self::BREAST_UTZ_RIGHT_BREAST => RadiologyTestEnum::BREAST_UTZ->description(),
            self::BREAST_UTZ_IMPRESSIONS => RadiologyTestEnum::BREAST_UTZ->description(),

            self::CRANIAL_LABEL => RadiologyTestEnum::CRANIAL->description(),
            self::CRANIAL_FINDINGS => RadiologyTestEnum::CRANIAL->description(),
            self::CRANIAL_IMPRESSIONS => RadiologyTestEnum::CRANIAL->description(),

            self::NECK_THYROID_OR_PAROTID_LABEL => RadiologyTestEnum::NECK_THYROID_OR_PAROTID->description(),
            self::NECK_THYROID_OR_PAROTID_FINDINGS => RadiologyTestEnum::NECK_THYROID_OR_PAROTID->description(),
            self::NECK_THYROID_OR_PAROTID_IMPRESSIONS => RadiologyTestEnum::NECK_THYROID_OR_PAROTID->description(),

            self::SCROTAL_UTZ_LABEL => RadiologyTestEnum::SCROTAL_UTZ->description(),
            self::SCROTAL_UTZ_FINDINGS => RadiologyTestEnum::SCROTAL_UTZ->description(),
            self::SCROTAL_UTZ_IMPRESSIONS => RadiologyTestEnum::SCROTAL_UTZ->description(),

            self::INGUINOSCROTAL_LABEL => RadiologyTestEnum::INGUINOSCROTAL->description(),
            self::INGUINOSCROTAL_FINDINGS => RadiologyTestEnum::INGUINOSCROTAL->description(),
            self::INGUINOSCROTAL_IMPRESSIONS => RadiologyTestEnum::INGUINOSCROTAL->description(),

            self::CHEST_UTZ_LABEL => RadiologyTestEnum::CHEST_UTZ->description(),
            self::CHEST_UTZ_FINDINGS => RadiologyTestEnum::CHEST_UTZ->description(),
            self::CHEST_UTZ_IMPRESSIONS => RadiologyTestEnum::CHEST_UTZ->description(),

            self::MAPPING_LABEL => RadiologyTestEnum::MAPPING->description(),
            self::MAPPING_FINDINGS => RadiologyTestEnum::MAPPING->description(),
            self::MAPPING_IMPRESSIONS => RadiologyTestEnum::MAPPING->description(),
        };
    }
}