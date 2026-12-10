import { useEffect, useRef, useState } from 'react';
import { AnimatePresence, motion } from 'framer-motion';
import { usePage } from '@inertiajs/react';
import PublicDesktopNav from './PublicDesktopNav';
import PublicMobileNav from './PublicMobileNav';

export default function PublicHeader() {
    const [menuOpen, setMenuOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const headerRef = useRef<HTMLElement>(null);
    const { preferences } = usePage<{
        preferences: { site_title: string; site_logo: string | null } | null;
    }>().props;

    useEffect(() => {
        const update = () => setScrolled(window.scrollY > 24);
        update();
        window.addEventListener('scroll', update, { passive: true });
        return () => window.removeEventListener('scroll', update);
    }, []);

    useEffect(() => {
        if (!menuOpen) return;
        const previous = document.body.style.overflow;
        const closeOnEscape = (event: KeyboardEvent) => {
            if (event.key === 'Escape') setMenuOpen(false);
        };
        window.addEventListener('keydown', closeOnEscape);
        document.body.style.overflow = 'hidden';
        return () => {
            window.removeEventListener('keydown', closeOnEscape);
            document.body.style.overflow = previous;
        };
    }, [menuOpen]);

    return (
        <header
            ref={headerRef}
            className={`sticky top-0 z-50 border-b transition-colors ${
                scrolled ? 'border-black/10 bg-[#fbf8ea]/95 backdrop-blur-md' : 'border-transparent bg-[#fbf8ea]'
            }`}
        >
            <div className="bv-container flex h-[84px] items-center justify-between">
                <a href="/" className="text-xl font-black tracking-[-0.05em]" aria-label="Home">
                    {preferences?.site_logo ? (
                        <img
                            src={preferences.site_logo}
                            alt={preferences.site_title || 'Home'}
                            className="h-10 w-auto max-w-40 object-contain"
                        />
                    ) : (
                        <>{preferences?.site_title || 'DAUD SUSU'}<span className="text-[#ff5e3a]">.</span></>
                    )}
                </a>
                <PublicDesktopNav />
                <button
                    type="button"
                    className="ml-auto flex h-11 w-11 items-center justify-center rounded-full border border-black/20 md:hidden"
                    aria-expanded={menuOpen}
                    aria-controls="public-mobile-navigation"
                    aria-label={menuOpen ? 'Close navigation' : 'Open navigation'}
                    onClick={() => setMenuOpen((open) => !open)}
                >
                    <span className="relative h-4 w-5">
                        <span className={`absolute left-0 top-1 h-0.5 w-5 bg-current transition ${menuOpen ? 'translate-y-1 rotate-45' : ''}`} />
                        <span className={`absolute left-0 top-3 h-0.5 w-5 bg-current transition ${menuOpen ? '-translate-y-1 -rotate-45' : ''}`} />
                    </span>
                </button>
            </div>
            <AnimatePresence>
                {menuOpen && (
                    <motion.div
                        id="public-mobile-navigation"
                        initial={{ opacity: 0, y: -12 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -12 }}
                        transition={{ duration: 0.2 }}
                        className="fixed inset-x-0 top-[84px] bottom-0 z-50 bg-[#fbf8ea] md:hidden"
                    >
                        <PublicMobileNav onNavigate={() => setMenuOpen(false)} />
                    </motion.div>
                )}
            </AnimatePresence>
        </header>
    );
}
