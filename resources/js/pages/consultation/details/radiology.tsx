import { Head, usePage } from '@inertiajs/react';
import TableList from '@/components/table';
import { IconChecklist, IconDownload, IconEdit, IconPlus, IconTrash } from '@tabler/icons-react';
import RadiologyModal, { ModalFormProps } from './radiology-modal';
import { Button } from '@/components/ui/button';
import { useState } from 'react';
import RadiologyResultsModal from './radiology-results-modal';
import CompleteConsultation from './complete-consultation';
import TableCounter from '@/components/table-counter';

interface InertiaProps {
    consultationDetails: {
        id: string;
        visit_id: string;
        patient_id: string;
        radiology: {
            id: string;
            inventory_id: string;
            inventory_name: string;
            quantity: string;
            sig: string;
            created_by: {
                full_name: string;
            };
            created_at: string;
            last_modified_by: {
                full_name: string;
            };
            updated_at: string;
        }[];
    };
}

const Radiology = ({ showTab }: { showTab: boolean }) => {
    const { consultationDetails, radiology } = usePage().props as unknown as InertiaProps;

    const [formShow, setFormShow] = useState(false);
    const [resultsShow, setResultsShow] = useState(false);
    const [resultsData, setResultsData] = useState([]);
    const [hasPendingLab, setHasPendingLab] = useState(false);
    const defaultData = {
        visit_id: consultationDetails.visit_id,
        radiology_id: '',
        radiology_package_id: '',
        other_test_ids: [] as string[],
    };

    const [modalDetails, setModalDetails] = useState({
        formType: 'Add',
        formData: { ...defaultData },
    });

    const header = [
        { name: '#', width: '5%', align: 'right' },
        { name: 'DateTime', align: 'left' },
        { name: 'Tests', className: 'sticky-left', align: 'left' },
        { name: 'Status', align: 'left' },
        { name: '', align: 'center' },
    ];

    const toggleModal = (formType: string, formData: ModalFormProps | null) => {
        setFormShow(true);
        setModalDetails({
            formType: formType,
            formData: formData ?? modalDetails.formData,
        });
    };

    const toggleResultsModal = (testData) => {
        setResultsShow(true);
        setResultsData(testData);
    };

    return (
        <>
            <div className={'tab-content mt-3' + (!showTab ? ' hidden' : '')}>
                <div className="tab-pane fade show active" role="tabpanel" tabIndex={4}>
                    <RadiologyModal
                        formShow={formShow}
                        setFormShow={setFormShow}
                        formType={modalDetails.formType}
                        formData={modalDetails.formData}
                        hasPendingLab={hasPendingLab}
                    />
                    <RadiologyResultsModal
                        resultsShow={resultsShow}
                        setResultsShow={setResultsShow}
                        resultsData={resultsData}
                    />
                    <div className="card border shadow-none">
                        <div className="card-body">
                            <div className="row w-100">
                                <div className="d-flex justify-content-between mt-2 mb-2">
                                    <CompleteConsultation />
                                    <Button
                                        size="lg"
                                        onClick={() => toggleModal('Add', defaultData)}
                                    >
                                        <i>
                                            <IconPlus className="me-1" />
                                        </i>
                                        Add Radiology Request
                                    </Button>
                                </div>
                                <TableCounter table={radiology} tableTitle="Radiology" />
                                <TableList header={header} hasPage={false}>
                                    {radiology.map((item, index) => {
                                        if (!item.is_completed) {
                                            setHasPendingLab(true);
                                        }
                                        return (
                                            <tr key={'cons-lab-' + index}>
                                                <td className="text-right">
                                                    <h5>{index + 1}</h5>
                                                </td>
                                                <td>
                                                    <h5>{item.created_at}</h5>
                                                </td>
                                                <td>
                                                    {item.test_data.map((testData, testIndex) => (
                                                        <h6
                                                            key={
                                                                'cons-lab-' +
                                                                index +
                                                                '-test-' +
                                                                testIndex
                                                            }
                                                        >
                                                            {testData.test.name}
                                                        </h6>
                                                    ))}
                                                </td>
                                                <td>
                                                    {item.is_completed ? (
                                                        <span className="badge text-bg-success">
                                                            Completed
                                                        </span>
                                                    ) : (
                                                        <span className="badge text-bg-danger">
                                                            Pending
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="text-center">
                                                    <Button
                                                        rounded={true}
                                                        className="me-1 mb-1"
                                                        title="View Results"
                                                        onClick={() =>
                                                            toggleResultsModal(item.test_data)
                                                        }
                                                    >
                                                        <i>
                                                            <IconChecklist />
                                                        </i>
                                                    </Button>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                    {radiology.length === 0 && (
                                        <tr>
                                            <td
                                                colSpan={5}
                                                className="fs-6 text-danger text-center"
                                            >
                                                No record
                                            </td>
                                        </tr>
                                    )}
                                </TableList>
                                <TableCounter table={radiology} tableTitle="Radiology" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
};

export default Radiology;
