import { useRef } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import ImageContainer from '../../Components/ImageContainer';
import useGsapContext from '../../Animations/useGsapContext';

type TeamMember = {
    id: number;
    name: string;
    title: string;
    picture_url: string | null;
};

export default function Team({
    teamMembers,
    seo,
}: {
    teamMembers: TeamMember[];
    seo: { title: string; description: string };
}) {
    const scopeRef = useRef<HTMLDivElement>(null);
    useGsapContext(scopeRef);

    return (
        <PublicLayout>
            <Head title={seo.title}>
                <meta name="description" content={seo.description} />
            </Head>
            <div ref={scopeRef}>
                <section className="bv-section border-b border-black/10">
                    <div className="bv-container">
                        <SectionHeading
                            eyebrow="Our team"
                            title="People behind the service."
                            copy="Get to know the people supporting Daud Susu customers and communities."
                        />
                    </div>
                </section>
                <section className="bv-section">
                    <div className="bv-container">
                        {teamMembers.length > 0 ? (
                            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                                {teamMembers.map((member) => (
                                    <article key={member.id} data-gsap-reveal>
                                        {member.picture_url ? (
                                            <ImageContainer src={member.picture_url} alt={member.name} aspect="aspect-[4/5]" />
                                        ) : (
                                            <div className="aspect-[4/5] rounded bg-[#deddd4]" aria-label={`${member.name} portrait unavailable`} />
                                        )}
                                        <h2 className="mt-5 text-xl font-bold tracking-tight">{member.name}</h2>
                                        <p className="mt-1 text-sm text-black/55">{member.title}</p>
                                    </article>
                                ))}
                            </div>
                        ) : (
                            <div className="rounded-xl border border-dashed border-black/20 py-16 text-center">
                                <p className="text-lg font-semibold">Team profiles are being updated.</p>
                            </div>
                        )}
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
