import type { ReactNode } from 'react';

export default function AdminPageHeader({
    title,
    description,
    actions,
    breadcrumbs,
}: {
    title: string;
    description?: string;
    actions?: ReactNode;
    breadcrumbs?: string[];
}) {
    return (
        <header className="mb-6">
            {breadcrumbs && breadcrumbs.length > 0 && (
                <nav className="mb-3 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                    {breadcrumbs.map((item, index) => (
                        <span key={`${item}-${index}`} className="flex items-center gap-2">
                            {index > 0 && <span aria-hidden="true">/</span>}
                            <span className={index === breadcrumbs.length - 1 ? 'text-slate-900' : ''}>{item}</span>
                        </span>
                    ))}
                </nav>
            )}
            <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight text-slate-950">{title}</h1>
                    {description && <p className="mt-1 text-sm text-slate-500">{description}</p>}
                </div>
                {actions && <div className="flex items-center gap-2">{actions}</div>}
            </div>
        </header>
    );
}
