import { useState } from 'react';
import { AnimatePresence, motion } from 'framer-motion';

const links = [
    { label: 'Company', href: '/company' },
    { label: 'Services', href: '/services', mega: true },
    { label: 'Gallery', href: '/#gallery' },
    { label: 'Team', href: '/team' },
    { label: 'Insights', href: '/blogs' },
];

export default function PublicDesktopNav() {
    const [servicesOpen, setServicesOpen] = useState(false);

    return (
        <nav className="hidden items-center gap-8 md:flex" aria-label="Primary navigation">
            {links.map((link) =>
                link.mega ? (
                    <button
                        key={link.label}
                        type="button"
                        className="relative py-7 text-sm font-semibold"
                        aria-expanded={servicesOpen}
                        aria-controls="public-services-mega-menu"
                        onMouseEnter={() => setServicesOpen(true)}
                        onClick={() => setServicesOpen((open) => !open)}
                    >
                        {link.label}
                    </button>
                ) : (
                        <a key={link.label} href={link.href} className="text-sm font-semibold">
                        {link.label}
                    </a>
                ),
            )}
            <a href="/landing" className="bv-button bv-button-primary">
                Start a project
                <span aria-hidden="true">↗</span>
            </a>
            <AnimatePresence>
                {servicesOpen && (
                    <motion.div
                        id="public-services-mega-menu"
                        initial={{ opacity: 0, y: -8 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -8 }}
                        transition={{ duration: 0.18 }}
                        className="absolute left-0 right-0 top-[84px] border-y border-black/10 bg-[#171713] text-white"
                        onMouseLeave={() => setServicesOpen(false)}
                    >
                        <div className="bv-container grid grid-cols-3 gap-8 py-10">
                            {['Savings & accounts', 'Loans & credit', 'Digital banking'].map((item, index) => (
                                <a key={item} href="/services" className="group border-l border-white/20 pl-5">
                                    <span className="text-xs text-white/50">0{index + 1}</span>
                                    <span className="mt-4 block text-2xl font-bold tracking-tight group-hover:text-[#c8ff52]">
                                        {item}
                                    </span>
                                </a>
                            ))}
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>
        </nav>
    );
}
