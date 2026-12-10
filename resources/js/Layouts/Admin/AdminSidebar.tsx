import type { ReactNode } from 'react';

const items = [
    ['Overview', '/dashboard'],
    ['Articles', '/articles'],
    ['Preferences', '/preferences'],
    ['Team', '/preferences'],
    ['Gallery', '/preferences'],
    ['Notifications', '/guest-notifications'],
];

export default function AdminSidebar({
    open,
    onClose,
}: {
    open: boolean;
    onClose: () => void;
}) {
    return (
        <>
            {open && (
                <button
                    type="button"
                    className="fixed inset-0 z-40 bg-slate-950/30 lg:hidden"
                    aria-label="Close sidebar"
                    onClick={onClose}
                />
            )}
            <aside
                className={`fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 ${
                    open ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="flex h-16 items-center border-b border-slate-200 px-5">
                    <a href="/dashboard" className="font-bold tracking-tight text-slate-950" aria-label="Admin dashboard">
                        Admin<span className="text-blue-600">.</span>
                    </a>
                    <button type="button" className="ml-auto lg:hidden" onClick={onClose} aria-label="Close sidebar">
                        ×
                    </button>
                </div>
                <nav className="flex-1 px-3 py-5" aria-label="Admin navigation">
                    {items.map(([label, href], index) => (
                        <a
                            key={label}
                            href={href}
                            className={`mb-1 flex min-h-10 items-center gap-3 rounded-lg px-3 text-sm font-medium ${
                                index === 0 ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950'
                            }`}
                        >
                            <span className="h-4 w-4 rounded border border-current opacity-70" aria-hidden="true" />
                            {label}
                        </a>
                    ))}
                </nav>
                <div className="border-t border-slate-200 p-4">
                    <a href="/profile" className="flex items-center gap-3 rounded-lg px-2 py-2 text-sm">
                        <span className="grid h-9 w-9 place-items-center rounded-full bg-slate-900 text-xs font-bold text-white">A</span>
                        <span>
                            <span className="block font-semibold text-slate-900">Account</span>
                            <span className="block text-xs text-slate-500">Manage profile</span>
                        </span>
                    </a>
                </div>
            </aside>
        </>
    );
}
