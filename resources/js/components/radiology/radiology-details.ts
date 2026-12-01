import { AddOrUpdateRadiologyDetailsFormProps } from "./new-radiology";

export interface RadiologyDetailsProps {
    id: string;
    full_name?: string;
    age?: string;
    gender?: {
        name: string;
    };
    status?: {
        name: string;
    };
}

export interface RadiologyDetailsTabProps {
    RadiologyDetails: AddOrUpdateRadiologyDetailsFormProps & {
        id: string;
    };
}