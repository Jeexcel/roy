import type { ButtonHTMLAttributes, AnchorHTMLAttributes, ReactNode } from 'react';

type CommonProps = {
    variant?: 'primary' | 'secondary';
    children: ReactNode;
};

export function PublicButton({
    variant = 'primary',
    children,
    className = '',
    ...props
}: CommonProps & ButtonHTMLAttributes<HTMLButtonElement>) {
    return (
        <button
            className={`bv-button bv-button-${variant} ${className}`}
            {...props}
        >
            {children}
        </button>
    );
}

export function PublicLink({
    variant = 'primary',
    children,
    className = '',
    ...props
}: CommonProps & AnchorHTMLAttributes<HTMLAnchorElement>) {
    return (
        <a className={`bv-button bv-button-${variant} ${className}`} {...props}>
            {children}
        </a>
    );
}
