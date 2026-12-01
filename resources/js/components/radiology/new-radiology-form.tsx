import { AddOrUpdateRadiologyFormProps } from './new-radiology';
import { Select } from '../ui/select';
import { usePage } from '@inertiajs/react';
import axios from 'axios';
import { useEffect, useState } from 'react';
import { Label } from '../ui/label';
import { IconCheck, IconSquareCheck, IconSquareCheckFilled } from '@tabler/icons-react';
import { Options } from '@/types/options';
import InputError from '../input-error';
import { getTests } from '@/actions/App/Http/Controllers/RadiologyController';

interface InertiaProps {
    radiologyFormOptions: {
        radiologyPackageOptions: Options[];
    };
}

const NewRadiologyForm = ({ data, setData, errors = {} }: AddOrUpdateRadiologyFormProps) => {
    const { radiologyFormOptions } = usePage().props as unknown as InertiaProps;
    const { radiologyPackageOptions } = radiologyFormOptions;
    const [selectedPackage, setSelectedPackage] = useState<
        Partial<{
            name: string;
            price: string;
            tests: { name: string }[];
        }>
    >({});
    const [otherTests, setOtherTests] = useState<
        {
            tests: {
                id: string;
                name: string;
            }[];
            type: string;
        }[]
    >([]);

    const getTestOptions = async (RadiologyPackageId: number) => {
        await axios.get(getTests(RadiologyPackageId).url).then((res) => {
            setOtherTests(res.data.otherTests);
            setSelectedPackage(res.data.selectedPackage);
        });
    };

    const togglePackage = (value: string) => {
        setData('radiology_package_id', value);
        if (value === '') {
            setSelectedPackage({});
            setOtherTests([]);

            return;
        }

        const RadiologyPackageId = parseInt(value);

        if (isNaN(RadiologyPackageId)) {
            return;
        }

        getTestOptions(RadiologyPackageId);
    };

    const updateOtherTest = (e: React.ChangeEvent<HTMLInputElement>) => {
        if (e.target.checked) {
            setData('other_radiology_test_ids', [...data.other_radiology_test_ids, parseInt(e.target.value)]);
        } else {
            setData(
                'other_radiology_test_ids',
                data.other_radiology_test_ids.filter((item) => parseInt(item) !== parseInt(e.target.value)),
            );
        }
    };

    useEffect(() => {
        if (data.radiology_package_id !== '') {
            togglePackage(data.radiology_package_id);
        }
    }, []);

    return (
        <>
            <div className="mb-3">
                <Select
                    value={data.radiology_package_id}
                    onChange={(e) => togglePackage(e.target.value)}
                    options={radiologyPackageOptions}
                    type="Package"
                />
                <InputError message={errors.radiology_package_id} className="mt-2" />
            </div>
            {Object.keys(selectedPackage).length > 0 && data.radiology_package_id !== '' && (
                <div className="mt-2">
                    <Label className="form-label fs-5">Selected Package</Label>
                    <div>
                        <Label className="form-label fs-4">
                            {selectedPackage.name}{' '}
                            {selectedPackage.price !== '0.00' && <>({selectedPackage.price})</>}
                        </Label>
                        <div className="row">
                            {selectedPackage.tests?.map((itemTest, indexTest) => (
                                <div
                                    className={'col-md-6'}
                                    key={'selectedPackageTest-' + indexTest}
                                >
                                    <Label>
                                        <IconSquareCheckFilled className="text-success" /> {itemTest.name}
                                    </Label>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            )}
            {otherTests.length > 0 && (
                <Label className="form-label fs-5 mt-2">Select Other Tests (optional)</Label>
            )}
            {otherTests?.map((item, index) => (
                <div key={'lab-type-' + index}>
                    <Label className="form-label fs-4">{item.type}</Label>
                    <div className="row">
                        {item.tests.map((itemTest, indexTest) => (
                            <div className={'col-md-6'} key={'otherTests-' + indexTest}>
                                <div className="form-check form-check-inline">
                                    <input
                                        className="form-check-input success"
                                        type="checkbox"
                                        id={'other-radiology-test-' + itemTest.id}
                                        value={itemTest.id}
                                        onChange={(e) => updateOtherTest(e)}
                                        name="other-test"
                                        checked={data.other_radiology_test_ids.includes(itemTest.id)}
                                    />
                                    <label
                                        className="form-check-label"
                                        htmlFor={'other-radiology-test-' + itemTest.id}
                                    >
                                        {itemTest.name}
                                    </label>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            ))}
            <InputError message={errors.other_radiology_test_ids} className="mt-2" />
        </>
    );
};

export default NewRadiologyForm;
