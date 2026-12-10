import { usePage } from '@inertiajs/react';

export default function PublicFooter() {
    const { preferences } = usePage<{
        preferences: { site_title: string } | null;
    }>().props;

    return (
        <footer className="border-t border-black/10 bg-[#171713] text-white">
            <div className="bv-container grid gap-10 py-12 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <p className="bv-eyebrow mb-4 text-white">Stay distinctive</p>
                    <p className="max-w-xl text-4xl font-bold tracking-tight">
                        {preferences?.site_title || 'Daud Susu'} — banking built around community.
                    </p>
                </div>
                <div className="flex flex-wrap gap-6 text-sm">
                    <a href="/company">Company</a>
                    <a href="/services">Services</a>
                    <a href="/blogs">Insights</a>
                    <a href="/privacy-policy">Privacy</a>
                    <a href="/terms-and-conditions">Terms</a>
                    <a href="/team">Team</a>
                </div>
            </div>
        </footer>
    );
}
