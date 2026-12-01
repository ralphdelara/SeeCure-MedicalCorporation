import { Options } from '@/types/options';
import { AddOrUpdateRadiologyFormProps } from '@/components/radiology/new-radiology';
import FormHeader from '@/components/ui/form-header';
import NewRadiologyForm from '@/components/radiology/new-radiology-form';

interface InertiaProps {
    radiologyOptions: Options[];
}

const RadiologyForm = ({ data, setData, errors = {} }: AddOrUpdateRadiologyFormProps) => {
    return (
        <>
            <FormHeader>Radiology Request</FormHeader>
            <NewRadiologyForm data={data} setData={setData} errors={errors} />
        </>
    );
};

export default RadiologyForm;
