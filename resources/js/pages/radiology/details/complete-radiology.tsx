import { completeRadiology } from '@/actions/App/Http/Controllers/RadiologyController';
import ConfirmButton from '@/components/confirm-button';
import { radiology } from '@/routes';
import { usePage } from '@inertiajs/react';
import { IconChecklist } from '@tabler/icons-react';

const CompleteRadiology = () => {
    const { radiologyDetails } = usePage().props as unknown as {
        radiologyDetails: {
            id: string;
            moveToText: string;
        };
    };

    return (
        <ConfirmButton
            requestMethod="PATCH"
            url={completeRadiology(radiologyDetails.id).url}
            msg={
                radiologyDetails.moveToText !== 'Completed'
                ? 'This will move the patient to "' + radiologyDetails.moveToText + '" and the radiology will be marked as completed!'
                : 'This will complete the Patient Visit.'
            }
            title="Complete Radiology"
            successTitle="Success!"
            successMsg="The radiology record has been completed."
            successUrl={radiology().url}
            size="lg"
        >
            <IconChecklist />
            Complete Radiology
        </ConfirmButton>
    );
};

export default CompleteRadiology;
