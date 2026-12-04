import { IconEye, IconFlask, IconScan, IconStethoscope } from '@tabler/icons-react';
import { Button } from '@/components/ui/button';
import { router, usePage } from '@inertiajs/react';
import { getConsultationDetails } from '@/actions/App/Http/Controllers/ConsultationController';
import DOMPurify from 'dompurify';
import { getRadiologyDetails } from '@/actions/App/Http/Controllers/RadiologyController';
import { Fragment } from 'react';

const VisitDetailsRadiology = ({ radiology }) => {
    const { patientDetails } = usePage().props;

    return (
        <>
            <div className="d-flex justify-content-between">
                <h4 className="fw-bolder">
                    <IconScan /> Radiology
                </h4>
            </div>

            <table className="table" style={{ width: '100%' }}>
                <thead className="text-dark fs-4 table-success border-success">
                    <tr>
                        <th style={{ width: '30%' }}>Test</th>
                        <th style={{ width: '30%' }}>Value</th>
                        <th style={{ width: '20%' }}>Performed By</th>
                        <th style={{ width: '20%' }}>Date Performed</th>
                    </tr>
                </thead>
                <tbody>
                    {radiology?.map((item, index) => (
                        <Fragment key={'radio-' + index}>
                            {item.test_data.map((testItem, testIndex) => (
                                <Fragment key={'radio-' + index + '-' + testIndex}>
                                    {testItem.fields.length > 1 && (
                                        <Fragment>
                                            {testItem.fields.map((field, fieldIndex) => {
                                                console.log(testItem);
                                                return (
                                                <tr key={'radio-testList-' + index + '-' + fieldIndex}>
                                                    <td>
                                                        {field.field.field_type === 'label' ? <b>{field.field.name}</b> : field.field.name}
                                                    </td>
                                                    <td>
                                                        <div
                                                            className="fw-semibold html-list-reset text-dark"
                                                            dangerouslySetInnerHTML={{
                                                                __html: DOMPurify.sanitize(field.value),
                                                            }}
                                                        ></div>
                                                    </td>
                                                    <td>
                                                        <h6 className="fw-normal">
                                                            {field.field.field_type !== 'label' ? item.performed_by?.full_name ?? '' : ''}
                                                        </h6>
                                                    </td>
                                                    <td>
                                                        <h6 className="fw-normal">
                                                            {field.field.field_type !== 'label' ? item.date_performed ?? '' : ''}
                                                        </h6>
                                                    </td>
                                                </tr>
                                            )})}
                                        </Fragment>
                                    )}
                                    {testItem.fields.length === 1 && (
                                        <tr>
                                            <td className="text-nowrap">
                                                <h5 className="fw-bolder">{testItem.test.name}</h5>{' '}
                                                {testItem.fields[0].field.unit != '' && (
                                                    <small>
                                                        <i>({testItem.fields[0].field.unit})</i>
                                                    </small>
                                                )}
                                            </td>
                                            <td className="p-2">
                                                <h5>{testItem.fields[0].value}</h5>
                                            </td>
                                            <td>
                                                {getNormalRange(
                                                    testItem.fields[0].field,
                                                    patientDetails.gender.id,
                                                )}
                                            </td>
                                            <td>
                                                <h6 className="fw-normal">
                                                    {testItem.performed_by?.full_name ?? ''}
                                                </h6>
                                            </td>
                                            <td>
                                                <h6 className="fw-normal">
                                                    {testItem.date_performed ?? ''}
                                                </h6>
                                            </td>
                                        </tr>
                                    )}
                                </Fragment>
                            ))}
                        </Fragment>
                    ))}
                </tbody>
            </table>
        </>
    );
};

export default VisitDetailsRadiology;
