export default function PublicMobileNav({ onNavigate }: { onNavigate: () => void }) {
    const links = [
        ['Company', '/company'],
        ['Services', '/services'],
        ['Gallery', '/#gallery'],
        ['Team', '/team'],
        ['Insights', '/blogs'],
    ] as const;

    return (
        <nav className="bv-container flex h-full flex-col justify-between py-8" aria-label="Mobile navigation">
            <div className="divide-y divide-black/10">
                {links.map(([label, href], index) => (
                    <a
                        key={label}
                        href={href}
                        onClick={onNavigate}
                        className="flex items-center justify-between py-5 text-3xl font-bold tracking-tight"
                    >
                        {label}
                        <span className="text-sm text-black/40">0{index + 1}</span>
                    </a>
                ))}
            </div>
            <a href="/landing" onClick={onNavigate} className="bv-button bv-button-primary w-full">
                Start a project
            </a>
        </nav>
    );
}
