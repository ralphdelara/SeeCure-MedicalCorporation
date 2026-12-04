import { useEffect } from 'react';
import { usePage } from '@inertiajs/react';
import '@/assets/css/print-radiology.css';
import { Fragment } from 'react';
import RadiologyUltrasound from './radiology-ultrasound';
import RadiologyUltrasoundBreast from './radiology-ultrasound-breast';

const Default = () => {
    const { printData } = usePage().props as unknown as {
        printTitle: string;
        printData: { name: string; fields: any[] }[];
    };

    useEffect(() => {
        setTimeout(() => {
            window.print();
            //window.close();
        }, 1000);
    }, []);

    return (
        <>
            {printData.map((item, index) => (
                <Fragment key={'print-' + index}>
                    {index > 0 && <div className="page-break"></div>}
                    {item.name === 'Breast UTZ' && <RadiologyUltrasoundBreast item={item} index={index} />}
                    {!['Breast UTZ'].includes(item.name) && (
                            <RadiologyUltrasound item={item} index={index} />
                        )}
                </Fragment>
            ))}
        </>
    );
};

export default Default;
