import { useEffect } from 'react';
import type { ButtonHTMLAttributes, ReactNode, SelectHTMLAttributes } from 'react';

export function AdminButton({
    variant = 'primary',
    className = '',
    children,
    ...props
}: ButtonHTMLAttributes<HTMLButtonElement> & {
    variant?: 'primary' | 'secondary' | 'danger';
    children: ReactNode;
}) {
    const variants = {
        primary: 'border-blue-600 bg-blue-600 text-white hover:bg-blue-700',
        secondary: 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50',
        danger: 'border-red-600 bg-red-600 text-white hover:bg-red-700',
    };

    return (
        <button
            type={props.type ?? 'button'}
            className={`inline-flex min-h-10 items-center justify-center rounded-lg border px-3.5 text-sm font-semibold transition disabled:cursor-not-allowed disabled:opacity-50 ${variants[variant]} ${className}`}
            {...props}
        >
            {children}
        </button>
    );
}

export function AdminModal({
    open,
    title,
    onClose,
    children,
}: {
    open: boolean;
    title: string;
    onClose: () => void;
    children: ReactNode;
}) {
    useEffect(() => {
        if (!open) return;
        const closeOnEscape = (event: KeyboardEvent) => {
            if (event.key === 'Escape') onClose();
        };
        window.addEventListener('keydown', closeOnEscape);
        return () => window.removeEventListener('keydown', closeOnEscape);
    }, [open, onClose]);

    if (!open) return null;

    return (
        <div className="fixed inset-0 z-[70] grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="admin-modal-title">
            <button type="button" className="absolute inset-0 bg-slate-950/40" onClick={onClose} aria-label="Close modal" />
            <section className="relative w-full max-w-lg rounded-xl border border-slate-200 bg-white shadow-xl">
                <header className="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 id="admin-modal-title" className="text-base font-semibold">{title}</h2>
                    <button type="button" className="h-9 w-9 rounded-full text-xl text-slate-500 hover:bg-slate-100" onClick={onClose} aria-label="Close">
                        ×
                    </button>
                </header>
                <div className="p-5">{children}</div>
            </section>
        </div>
    );
}

export function AdminSelect(props: SelectHTMLAttributes<HTMLSelectElement>) {
    return <select className="admin-field" {...props} />;
}
