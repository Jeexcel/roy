export default function AdminTopNav({
    onMenu,
}: {
    onMenu: () => void;
}) {
    return (
        <header className="sticky top-0 z-30 flex h-16 items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6">
            <button
                type="button"
                className="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 lg:hidden"
                onClick={onMenu}
                aria-label="Open sidebar"
            >
                <span className="h-4 w-5 border-y-2 border-slate-700" aria-hidden="true" />
            </button>
            <div className="ml-auto flex items-center gap-2">
                <button type="button" className="grid h-10 w-10 place-items-center rounded-full border border-slate-200" aria-label="Notifications">
                    <span className="h-2 w-2 rounded-full bg-blue-600" />
                </button>
                <a href="/profile" className="grid h-10 w-10 place-items-center rounded-full bg-slate-900 text-xs font-bold text-white" aria-label="Profile">
                    A
                </a>
            </div>
        </header>
    );
}
