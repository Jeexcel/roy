import type { ReactNode } from 'react';

export function AdminAlert({
    tone = 'info',
    children,
}: {
    tone?: 'info' | 'success' | 'warning' | 'danger';
    children: ReactNode;
}) {
    const tones = {
        info: 'border-blue-200 bg-blue-50 text-blue-800',
        success: 'border-emerald-200 bg-emerald-50 text-emerald-800',
        warning: 'border-amber-200 bg-amber-50 text-amber-800',
        danger: 'border-red-200 bg-red-50 text-red-800',
    };

    return (
        <div className={`rounded-lg border px-4 py-3 text-sm ${tones[tone]}`} role="status">
            {children}
        </div>
    );
}

export function AdminEmptyState({
    title,
    copy,
    action,
}: {
    title: string;
    copy: string;
    action?: ReactNode;
}) {
    return (
        <div className="rounded-xl border border-dashed border-slate-300 px-6 py-12 text-center">
            <div className="mx-auto h-10 w-10 rounded-full bg-slate-100" aria-hidden="true" />
            <h3 className="mt-4 text-base font-semibold text-slate-900">{title}</h3>
            <p className="mt-2 text-sm text-slate-500">{copy}</p>
            {action && <div className="mt-5">{action}</div>}
        </div>
    );
}

export function AdminLoading({ label = 'Loading' }: { label?: string }) {
    return (
        <div className="flex items-center gap-3 text-sm text-slate-500" role="status">
            <span className="h-4 w-4 animate-spin rounded-full border-2 border-slate-300 border-t-blue-600" />
            {label}
        </div>
    );
}
