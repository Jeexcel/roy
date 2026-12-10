import type { ReactNode } from 'react';
import SectionHeading from './SectionHeading';

export default function ReusableContentSection({
    eyebrow,
    title,
    copy,
    children,
    dark = false,
}: {
    eyebrow?: string;
    title: string;
    copy?: string;
    children: ReactNode;
    dark?: boolean;
}) {
    return (
        <section className={`bv-section ${dark ? 'bg-[#171713] text-white' : ''}`}>
            <div className="bv-container">
                <SectionHeading eyebrow={eyebrow} title={title} copy={copy} />
                <div className="mt-12">{children}</div>
            </div>
        </section>
    );
}
