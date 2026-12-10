import type { ReactNode } from 'react';
import PublicHeader from './PublicHeader';
import PublicFooter from './PublicFooter';

export default function PublicLayout({ children }: { children: ReactNode }) {
    return (
        <div className="min-h-screen bg-[#fbf8ea]">
            <PublicHeader />
            <main>{children}</main>
            <PublicFooter />
        </div>
    );
}
