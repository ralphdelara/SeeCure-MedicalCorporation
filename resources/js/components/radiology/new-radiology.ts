export interface AddOrUpdateRadiologyDetailsFormProps {
    radiology_id: string;
    radiology_package_id: string;
    other_radiology_test_ids: string[];
}

export interface AddOrUpdateRadiologyFormProps {
    data: AddOrUpdateRadiologyDetailsFormProps;
    setData: (key: keyof AddOrUpdateRadiologyDetailsFormProps, value: any) => void;
    errors?: Record<string, string>;
}
