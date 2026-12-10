import type { ImgHTMLAttributes } from 'react';

type Props = ImgHTMLAttributes<HTMLImageElement> & {
    aspect?: string;
};

export default function ImageContainer({
    aspect = 'aspect-[4/3]',
    className = '',
    alt = '',
    ...props
}: Props) {
    return (
        <div className={`bv-image-frame ${aspect} ${className}`} data-gsap-image>
            <img alt={alt} {...props} />
        </div>
    );
}
