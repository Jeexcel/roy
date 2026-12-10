type Props = {
    eyebrow?: string;
    title: string;
    copy?: string;
    align?: 'left' | 'center';
};

export default function SectionHeading({
    eyebrow,
    title,
    copy,
    align = 'left',
}: Props) {
    return (
        <header
            className={align === 'center' ? 'mx-auto max-w-4xl text-center' : 'max-w-4xl'}
            data-gsap-reveal
        >
            {eyebrow && <p className="bv-eyebrow mb-5">{eyebrow}</p>}
            <h2 className="bv-heading">{title}</h2>
            {copy && <p className="bv-copy mt-6 max-w-2xl">{copy}</p>}
        </header>
    );
}
