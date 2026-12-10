import { useRef } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import ImageContainer from '../../Components/ImageContainer';
import useGsapContext from '../../Animations/useGsapContext';

type Article = {
    id: number;
    title: string;
    slug: string;
    excerpt: string;
    main_picture_url: string | null;
};

export default function Blogs({
    articles,
    seo,
}: {
    articles: Article[];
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
                            eyebrow="Insights"
                            title="Latest articles."
                            copy="Updates, perspectives, and information from Daud Susu."
                        />
                    </div>
                </section>
                <section className="bv-section">
                    <div className="bv-container">
                        {articles.length > 0 ? (
                            <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                                {articles.map((article) => (
                                    <a key={article.id} href={`/articles/blog/${article.slug}`} className="group" data-gsap-reveal>
                                        {article.main_picture_url ? (
                                            <ImageContainer src={article.main_picture_url} alt="" aspect="aspect-[16/10]" />
                                        ) : (
                                            <div className="aspect-[16/10] rounded bg-[#deddd4]" aria-hidden="true" />
                                        )}
                                        <h2 className="mt-5 text-2xl font-bold tracking-tight group-hover:text-[#315cff]">{article.title}</h2>
                                        <p className="bv-copy mt-3 line-clamp-3">{article.excerpt}</p>
                                        <span className="mt-5 inline-flex border-b border-black pb-1 text-sm font-bold">Read article ↗</span>
                                    </a>
                                ))}
                            </div>
                        ) : (
                            <div className="rounded-xl border border-dashed border-black/20 py-16 text-center">
                                <p className="text-lg font-semibold">No articles have been published yet.</p>
                            </div>
                        )}
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
