import { useRef, useState } from 'react';
import PublicLayout from '../Layouts/Public/PublicLayout';
import AdminLayout from '../Layouts/Admin/AdminLayout';
import SectionHeading from '../Components/SectionHeading';
import ImageContainer from '../Components/ImageContainer';
import { PublicButton, PublicLink } from '../Components/PublicButton';
import CTASection from '../Components/CTASection';
import ReusableContentSection from '../Components/ReusableContentSection';
import MotionReveal from '../Components/MotionReveal';
import useGsapContext from '../Animations/useGsapContext';
import AdminPageHeader from '../Components/AdminPageHeader';
import AdminCard from '../Components/AdminCard';
import AdminTable from '../Components/AdminTable';
import { AdminAlert, AdminEmptyState, AdminLoading } from '../Components/AdminFeedback';
import { AdminButton, AdminModal, AdminSelect } from '../Components/AdminControls';

type Props = {
    mode: 'public' | 'admin';
};

function PublicFoundation() {
    const scopeRef = useRef<HTMLDivElement>(null);
    useGsapContext(scopeRef);

    return (
        <PublicLayout>
            <div ref={scopeRef}>
                <section className="bv-section pb-12">
                    <div className="bv-container">
                        <MotionReveal>
                            <p className="bv-eyebrow mb-7">Design foundation</p>
                            <h1 className="bv-display max-w-[11ch]">Distinct by design.</h1>
                            <p className="bv-copy mt-8 max-w-xl">
                                A reusable public system with editorial scale, direct typography, restrained motion,
                                and flexible content patterns.
                            </p>
                            <div className="mt-8 flex flex-wrap gap-3">
                                <PublicLink href="/services">Explore services</PublicLink>
                                <PublicLink href="/company" variant="secondary">Meet the team</PublicLink>
                            </div>
                        </MotionReveal>
                    </div>
                </section>

                <ReusableContentSection
                    eyebrow="System in practice"
                    title="Built for clear, confident stories."
                    copy="Responsive grids and image-led sections provide consistent rhythm across public pages."
                >
                    <div className="grid gap-5 md:grid-cols-[1.35fr_0.65fr]">
                        <ImageContainer
                            src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1200' height='900'%3E%3Crect width='1200' height='900' fill='%23c8ff52'/%3E%3Ccircle cx='850' cy='300' r='260' fill='%23ff5e3a'/%3E%3C/svg%3E"
                            alt="Abstract green and coral brand composition"
                            aspect="aspect-[16/10]"
                        />
                        <div className="grid gap-5">
                            <ImageContainer
                                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='800' height='500'%3E%3Crect width='800' height='500' fill='%23315cff'/%3E%3Crect x='180' y='90' width='440' height='320' rx='220' fill='%23fbf8ea'/%3E%3C/svg%3E"
                                alt="Abstract blue and cream brand composition"
                                aspect="aspect-[4/3]"
                            />
                            <div className="border-t border-black/15 pt-5">
                                <p className="bv-eyebrow mb-3">Editorial grid</p>
                                <p className="bv-copy">Large statements, compact metadata, and generous negative space.</p>
                            </div>
                        </div>
                    </div>
                </ReusableContentSection>

                <section className="bv-section border-y border-black/10">
                    <div className="bv-container grid gap-10 md:grid-cols-2">
                        <SectionHeading eyebrow="Components" title="One system. Many stories." />
                        <div className="grid gap-3" data-gsap-reveal>
                            {['Strategy', 'Identity', 'Digital'].map((item, index) => (
                                <button key={item} type="button" className="flex items-center justify-between border-b border-black/15 py-5 text-left">
                                    <span className="text-xl font-bold">0{index + 1} / {item}</span>
                                    <span aria-hidden="true">↗</span>
                                </button>
                            ))}
                        </div>
                    </div>
                </section>

                <CTASection />
            </div>
        </PublicLayout>
    );
}

function AdminFoundation() {
    const [modalOpen, setModalOpen] = useState(false);

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Design foundation"
                description="Reusable dashboard patterns for CMS operations."
                breadcrumbs={['Admin', 'Design foundation']}
                actions={<AdminButton onClick={() => setModalOpen(true)}>Open modal</AdminButton>}
            />

            <div className="grid gap-5 xl:grid-cols-[1.4fr_0.6fr]">
                <AdminCard title="Recent content" action={<AdminButton variant="secondary">View all</AdminButton>}>
                    <AdminTable
                        columns={[
                            { label: 'Title', key: 'title' },
                            { label: 'Status', key: 'status' },
                            { label: 'Updated', key: 'updated' },
                        ]}
                        rows={[
                            { title: 'Services page', status: 'Published', updated: 'Today' },
                            { title: 'Team profile', status: 'Draft', updated: 'Yesterday' },
                            { title: 'New article', status: 'Review', updated: 'Dec 8' },
                        ]}
                    />
                </AdminCard>

                <div className="grid gap-5">
                    <AdminCard title="Status">
                        <AdminAlert tone="success">The design system is ready for CMS page implementation.</AdminAlert>
                    </AdminCard>
                    <AdminCard title="Quick form">
                        <label className="block text-sm font-medium text-slate-700">
                            Section type
                            <AdminSelect className="mt-2" defaultValue="editorial" aria-label="Section type">
                                <option value="editorial">Editorial</option>
                                <option value="gallery">Gallery</option>
                                <option value="cta">Call to action</option>
                            </AdminSelect>
                        </label>
                        <div className="mt-4">
                            <input className="admin-field" aria-label="Section title" placeholder="Section title" />
                        </div>
                    </AdminCard>
                </div>
            </div>

            <div className="mt-5 grid gap-5 md:grid-cols-2">
                <AdminCard title="Loading state">
                    <AdminLoading label="Loading content" />
                </AdminCard>
                <AdminCard title="Empty state">
                    <AdminEmptyState
                        title="No gallery items"
                        copy="Add an image to begin building this section."
                        action={<AdminButton variant="secondary">Add image</AdminButton>}
                    />
                </AdminCard>
            </div>

            <AdminModal open={modalOpen} title="Foundation modal" onClose={() => setModalOpen(false)}>
                <p className="text-sm text-slate-600">This modal establishes focus, layering, close behavior, and alert spacing.</p>
                <div className="mt-5 flex justify-end gap-2">
                    <AdminButton variant="secondary" onClick={() => setModalOpen(false)}>Cancel</AdminButton>
                    <AdminButton onClick={() => setModalOpen(false)}>Confirm</AdminButton>
                </div>
            </AdminModal>
        </AdminLayout>
    );
}

export default function DesignFoundation({ mode }: Props) {
    return mode === 'admin' ? <AdminFoundation /> : <PublicFoundation />;
}
