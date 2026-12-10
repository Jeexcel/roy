import { useRef } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import useGsapContext from '../../Animations/useGsapContext';

type Props = {
    kind: 'company' | 'services';
    page: { title: string; content: string };
    seo: { title: string; description: string };
};

export default function ContentPage(props: Props) {
    const scopeRef = useRef<HTMLDivElement>(null);
    useGsapContext(scopeRef);
    const isServices = props.kind === 'services';

    return (
        <PublicLayout>
            <Head title={props.seo.title}>
                <meta name="description" content={props.seo.description} />
                <meta property="og:title" content={props.seo.title} />
                <meta property="og:description" content={props.seo.description} />
            </Head>
            <div ref={scopeRef}>
                <section className="bv-section border-b border-black/10">
                    <div className="bv-container">
                        <p className="bv-eyebrow mb-7">{isServices ? 'What we offer' : 'About us'}</p>
                        <h1 className="bv-display max-w-[11ch]">{isServices ? 'Financial tools for daily progress.' : 'Community banking, locally rooted.'}</h1>
                    </div>
                </section>
                <section className="bv-section">
                    <div className="bv-container grid gap-10 lg:grid-cols-[0.55fr_1.45fr]">
                        <SectionHeading
                            eyebrow={props.page.title}
                            title={isServices ? 'Practical support.' : 'Built on trust.'}
                        />
                        <article
                            className="prose prose-lg max-w-none text-[#67675f] prose-headings:text-[#171713] prose-a:text-[#315cff]"
                            dangerouslySetInnerHTML={{ __html: props.page.content }}
                        />
                    </div>
                </section>
                {isServices && (
                    <section className="bv-section border-t border-black/10">
                        <div className="bv-container grid gap-px overflow-hidden rounded-lg border border-black/10 bg-black/10 md:grid-cols-3">
                            {[
                                ['Accounts', 'Savings and current accounts for earning, saving, and daily transactions.'],
                                ['Credit', 'Personal, business, and SME support with practical repayment options.'],
                                ['Digital', 'Mobile and online tools for convenient, connected banking.'],
                            ].map(([title, copy], index) => (
                                <article key={title} className="bg-[#fbf8ea] p-8" data-gsap-reveal>
                                    <p className="text-xs font-bold tracking-[0.14em] text-black/40">0{index + 1}</p>
                                    <h2 className="mt-12 text-3xl font-bold tracking-tight">{title}</h2>
                                    <p className="bv-copy mt-4">{copy}</p>
                                </article>
                            ))}
                        </div>
                    </section>
                )}
            </div>
        </PublicLayout>
    );
}
