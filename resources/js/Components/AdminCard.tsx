import type { ReactNode } from 'react';

export default function AdminCard({
    title,
    children,
    action,
}: {
    title?: string;
    children: ReactNode;
    action?: ReactNode;
}) {
    return (
        <section className="admin-card">
            {(title || action) && (
                <header className="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    {title && <h2 className="text-sm font-semibold text-slate-900">{title}</h2>}
                    {action}
                </header>
            )}
            <div className="p-5">{children}</div>
        </section>
    );
}
