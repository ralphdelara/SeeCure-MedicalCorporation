import { Options } from '@/types/options';
import { AddOrUpdateLaboratoryFormProps } from '@/components/laboratory/new-laboratory';
import NewLaboratoryForm from '@/components/laboratory/new-laboratory-form';
import FormHeader from '@/components/ui/form-header';

interface InertiaProps {
    laboratoryFormOptions: Options[];
}

const LaboratoryForm = ({ data, setData, errors = {} }: AddOrUpdateLaboratoryFormProps) => {
    return (
        <>
            <FormHeader>Laboratory Request</FormHeader>
            <NewLaboratoryForm data={data} setData={setData} errors={errors} />
        </>
    );
};

export default LaboratoryForm;
