import { usePage } from '@inertiajs/react';
import RadiologyHeader from './radiology-header';
import radiologyUltrasoundBg from '@/assets/images/print-templates/radiology_ultrasound.png';
import { Fragment } from 'react';
import DOMPurify from 'dompurify';

const RadiologyUltrasound = ({ item }: { item: { name: string; fields: any[] } }) => {
    const { rightFullName, rightLicNo } =
        usePage().props as unknown as {
            rightFullName: string;
            rightLicNo: string;
        };
    let marginTopFirst = 275;
    let marginTop = marginTopFirst;
    return (
        <div style={{ position: 'relative', width: '1000px' }}>
            <img src={radiologyUltrasoundBg} />
            <RadiologyHeader />
            <span style={{
                position: 'absolute',
                zIndex: 1,
                top: 0,
                left: 0,
                marginTop: '115px',
                marginLeft: '51px',
                fontSize: '21px',
                width: '875px',
                textAlign: 'center',
                whiteSpace: 'nowrap',
            }}>
                <b>{item.name.toUpperCase()}</b>
            </span>
            {item.fields.map((ultrasoundItem, ultrasoundIndex) => {
                if (ultrasoundIndex > 0) {
                    marginTop += 477;
                }

                return (
                    <Fragment key={'ultrasound-' + ultrasoundIndex}>
                        <span style={{
                            position: 'absolute',
                            zIndex: 1,
                            top: 0,
                            left: 0,
                            marginTop: marginTop + 'px',
                            marginLeft: '51px',
                            fontSize: '18px',
                            width: '875px',
                            whiteSpace: 'nowrap',
                        }}
                        className="html-list-reset"
                            dangerouslySetInnerHTML={{
                                __html: DOMPurify.sanitize(ultrasoundItem.value),
                            }}>
                        </span>
                    </Fragment>
                )
            })}

            <span style={{
                position: 'absolute',
                zIndex: 1,
                bottom: 0,
                right: 0,
                marginBottom: '48px',
                marginRight: '100px',
                fontSize: '18px',
                width: '361px',
                textAlign: 'center',
                whiteSpace: 'nowrap',
            }}>
                <b>{rightFullName}</b>
            </span>
            <span style={{
                position: 'absolute',
                zIndex: 1,
                bottom: 0,
                right: 0,
                marginBottom: '17px',
                marginRight: '100px',
                fontSize: '15px',
                width: '361px',
                textAlign: 'center',
                whiteSpace: 'nowrap',
            }}>
                PRC LICENSE NO. {rightLicNo}
            </span>
        </div>
    );
};

export default RadiologyUltrasound;
