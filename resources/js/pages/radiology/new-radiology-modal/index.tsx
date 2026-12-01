import { addOrUpdateRadiology } from '@/actions/App/Http/Controllers/RadiologyController';
import { AddOrUpdateRadiologyDetailsFormProps } from '@/components/radiology/new-radiology';
import NewRadiologyForm from '@/components/radiology/new-radiology-form';
import { Button } from '@/components/ui/button';
import { useForm } from '@inertiajs/react';
import { IconPlus } from '@tabler/icons-react';
import { useState } from 'react';
import Modal from 'react-bootstrap/Modal';
import toast, { Toaster } from 'react-hot-toast';

const NewRadiology = () => {
    const { data, setData, post, processing, errors, reset } =
        useForm<AddOrUpdateRadiologyDetailsFormProps>({
            radiology_id: '',
            radiology_package_id: '',
            other_radiology_test_ids: [],
        });

    const [showModal, setShowModal] = useState(false);

    const submitQueue = (e: React.SubmitEvent<HTMLFormElement>) => {
        e.preventDefault();

        post(addOrUpdateRadiology().url, {
            onSuccess: () => {
                setShowModal(false);
                reset();
                toast.success('Radiology has been added.');
            },
            onError: () => {
                toast.error('Failed to add radiology.');
            },
        });
    };

    return (
        <>
            <Button onClick={() => setShowModal(true)} hasIcon={true}>
                <IconPlus className="me-1" size={18} />
                Add Radiology
            </Button>
            <Toaster position="top-center" reverseOrder={false} />
            <Modal show={showModal} size="lg" onHide={() => setShowModal(false)}>
                <form onSubmit={submitQueue}>
                    <Modal.Header closeButton>
                        <Modal.Title>Add Radiology</Modal.Title>
                    </Modal.Header>
                    <Modal.Body>
                        <div className="wizard clearfix">
                            <div className="content clearfix">
                                <NewRadiologyForm data={data} setData={setData} errors={errors} />
                            </div>
                        </div>
                    </Modal.Body>
                    <Modal.Footer>
                        <Button variant="light" type="button" onClick={() => setShowModal(false)}>
                            Close
                        </Button>
                        <Button variant="default" type="submit" disabled={processing}>
                            Add Radiology
                        </Button>
                    </Modal.Footer>
                </form>
            </Modal>
        </>
    );
};

export default NewRadiology;
