import { useRef } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import ImageContainer from '../../Components/ImageContainer';
import useGsapContext from '../../Animations/useGsapContext';

type Article = {
    id: number;
    title: string;
    slug: string;
    content: string;
    main_picture_url: string | null;
};

export default function ArticleDetail({
    article,
    previousBlogs,
    seo,
}: {
    article: Article;
    previousBlogs: Article[];
    seo: { title: string; description: string };
}) {
    const scopeRef = useRef<HTMLDivElement>(null);
    useGsapContext(scopeRef);

    return (
        <PublicLayout>
            <Head title={seo.title}>
                <meta name="description" content={seo.description} />
                <meta property="og:title" content={seo.title} />
                <meta property="og:description" content={seo.description} />
                {article.main_picture_url && <meta property="og:image" content={article.main_picture_url} />}
            </Head>
            <div ref={scopeRef}>
                <section className="bv-section border-b border-black/10 pb-10">
                    <div className="bv-container">
                        <p className="bv-eyebrow mb-7">Article</p>
                        <h1 className="bv-heading max-w-5xl">{article.title}</h1>
                    </div>
                </section>
                <section className="bv-section pt-10">
                    <div className="bv-container grid gap-10 lg:grid-cols-[1fr_280px]">
                        <article>
                            {article.main_picture_url && (
                                <ImageContainer src={article.main_picture_url} alt="" aspect="aspect-[16/8]" className="mb-10" />
                            )}
                            <div
                                className="prose prose-lg max-w-none text-[#67675f] prose-headings:text-[#171713] prose-a:text-[#315cff]"
                                dangerouslySetInnerHTML={{ __html: article.content }}
                            />
                        </article>
                        {previousBlogs.length > 0 && (
                            <aside>
                                <h2 className="text-xs font-bold uppercase tracking-[0.14em] text-black/50">Previous articles</h2>
                                <div className="mt-4 divide-y divide-black/10 border-y border-black/10">
                                    {previousBlogs.map((previous) => (
                                        <a key={previous.id} href={`/articles/blog/${previous.slug}`} className="block py-4 text-sm font-bold hover:text-[#315cff]">
                                            {previous.title}
                                        </a>
                                    ))}
                                </div>
                            </aside>
                        )}
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
