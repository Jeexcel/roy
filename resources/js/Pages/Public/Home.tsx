import { useRef } from 'react';
import { Head, useForm, usePage } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import ImageContainer from '../../Components/ImageContainer';
import { PublicLink } from '../../Components/PublicButton';
import CTASection from '../../Components/CTASection';
import MotionReveal from '../../Components/MotionReveal';
import useGsapContext from '../../Animations/useGsapContext';

type GalleryImage = {
    id: number;
    image_url: string | null;
    caption: string | null;
};

type Article = {
    id: number;
    title: string;
    slug: string;
    main_picture_url: string | null;
    created_at: string | null;
};

type TeamMember = {
    id: number;
    name: string;
    title: string;
    picture_url: string | null;
};

type Props = {
    galleryImages: GalleryImage[];
    articles: Article[];
    teamMembers: TeamMember[];
    preferences: {
        site_title: string;
        site_logo: string | null;
        favicon: string | null;
        ceo_picture: string | null;
    } | null;
    seo: { title: string; description: string };
};

const services = [
    {
        title: 'Savings & Current Accounts',
        copy: 'Open savings accounts to earn interest or current accounts for daily transactions with debit card access.',
    },
    {
        title: 'Loans & Credit Facilities',
        copy: 'Access personal, business, and SME loans with flexible repayment options to achieve your financial goals.',
    },
    {
        title: 'Mobile & Online Banking',
        copy: 'Manage your finances conveniently with secure mobile and internet banking services.',
    },
];

export default function Home(props: Props) {
    const scopeRef = useRef<HTMLDivElement>(null);
    useGsapContext(scopeRef);
    const form = useForm({
        first_name: '',
        last_name: '',
        email: '',
        subject: '',
        message: '',
    });
    const { flash } = usePage<{ flash: { success?: string; error?: string } }>().props;

    function submit(event: React.FormEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post('/send-email', {
            preserveScroll: true,
        });
    }

    return (
        <PublicLayout>
            <Head title={props.seo.title}>
                <meta name="description" content={props.seo.description} />
                {props.preferences?.favicon && <link rel="icon" href={props.preferences.favicon} />}
                <meta property="og:title" content={props.seo.title} />
                <meta property="og:description" content={props.seo.description} />
                <meta property="og:type" content="website" />
            </Head>

            <div ref={scopeRef}>
                <section className="bv-section pb-10">
                    <div className="bv-container">
                        <MotionReveal>
                            <p className="bv-eyebrow mb-7">Community banking in Ghana</p>
                            <h1 className="bv-display max-w-[12ch]">
                                Built around how you live.
                            </h1>
                            <p className="bv-copy mt-8 max-w-2xl">
                                Reliable banking for individuals, businesses, and communities—with savings,
                                credit, and digital services designed for everyday progress.
                            </p>
                            <div className="mt-8 flex flex-wrap gap-3">
                                <PublicLink href="/services">Explore services</PublicLink>
                                <PublicLink href="/company" variant="secondary">About us</PublicLink>
                            </div>
                        </MotionReveal>
                    </div>
                </section>

                {props.galleryImages.length > 0 && (
                    <section id="gallery" className="bv-section pt-8">
                        <div className="bv-container">
                            <SectionHeading
                                eyebrow="Community"
                                title="Local support. Everyday impact."
                                copy="Explore moments from the community and organization."
                            />
                            <div className="mt-10 grid gap-5 md:grid-cols-12">
                                {props.galleryImages.slice(0, 5).map((image, index) => (
                                    <ImageContainer
                                        key={image.id}
                                        src={image.image_url || undefined}
                                        alt={image.caption || `Gallery image ${index + 1}`}
                                        aspect={index === 0 ? 'md:col-span-7 aspect-[16/10]' : 'md:col-span-5 aspect-[16/10]'}
                                        className={index >= 2 ? 'md:col-span-4' : ''}
                                    />
                                ))}
                            </div>
                        </div>
                    </section>
                )}

                <section className="bv-section border-y border-black/10">
                    <div className="bv-container grid gap-12 lg:grid-cols-[0.75fr_1.25fr] lg:items-start">
                        <SectionHeading eyebrow="Our company" title="Daud YahYah" copy="C.E.O" />
                        <div className="grid gap-8 md:grid-cols-[0.7fr_1.3fr] md:items-start">
                            {props.preferences?.ceo_picture && (
                                <ImageContainer
                                    src={props.preferences.ceo_picture}
                                    alt="C.E.O"
                                    aspect="aspect-[4/5]"
                                />
                            )}
                            <div>
                                <h3 className="text-2xl font-bold tracking-tight">About Daud Susu</h3>
                                <p className="bv-copy mt-5">
                                    Daud Susu is a local financial institution in Ghana dedicated to reliable
                                    banking services for individuals, businesses, and communities. The organization
                                    provides savings and current accounts, loans, and digital banking solutions
                                    with a focus on financial inclusion and trust.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <section className="bv-section">
                    <div className="bv-container">
                        <SectionHeading
                            eyebrow="Services"
                            title="Practical financial support."
                            copy="Account, credit, and digital tools for everyday needs."
                        />
                        <div className="mt-12 grid gap-px overflow-hidden rounded-lg border border-black/10 bg-black/10 md:grid-cols-3">
                            {services.map((service, index) => (
                                <article key={service.title} className="bg-[#fbf8ea] p-7 md:p-9" data-gsap-reveal>
                                    <p className="text-xs font-bold tracking-[0.14em] text-black/40">0{index + 1}</p>
                                    <h3 className="mt-12 text-2xl font-bold tracking-tight">{service.title}</h3>
                                    <p className="bv-copy mt-4">{service.copy}</p>
                                </article>
                            ))}
                        </div>
                    </div>
                </section>

                {props.teamMembers.length > 0 && (
                    <section className="bv-section border-t border-black/10">
                        <div className="bv-container">
                            <SectionHeading eyebrow="Team" title="People behind the service." />
                            <div className="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                                {props.teamMembers.map((member) => (
                                    <article key={member.id}>
                                        {member.picture_url && (
                                            <ImageContainer
                                                src={member.picture_url}
                                                alt={member.name}
                                                aspect="aspect-[4/5]"
                                            />
                                        )}
                                        <h3 className="mt-4 text-lg font-bold">{member.name}</h3>
                                        <p className="mt-1 text-sm text-black/55">{member.title}</p>
                                    </article>
                                ))}
                            </div>
                            <div className="mt-8">
                                <PublicLink href="/team" variant="secondary">Meet the team</PublicLink>
                            </div>
                        </div>
                    </section>
                )}

                {props.articles.length > 0 && (
                    <section className="bv-section bg-[#171713] text-white">
                        <div className="bv-container">
                            <SectionHeading eyebrow="Insights" title="Latest articles." />
                            <div className="mt-10 grid gap-5 md:grid-cols-3">
                                {props.articles.map((article) => (
                                    <a
                                        key={article.id}
                                        href={`/articles/blog/${article.slug}`}
                                        className="group border-t border-white/20 pt-5"
                                    >
                                        {article.main_picture_url && (
                                            <ImageContainer
                                                src={article.main_picture_url}
                                                alt=""
                                                aspect="aspect-[16/10]"
                                                className="mb-5"
                                            />
                                        )}
                                        <h3 className="text-2xl font-bold tracking-tight group-hover:text-[#c8ff52]">{article.title}</h3>
                                    </a>
                                ))}
                            </div>
                        </div>
                    </section>
                )}

                <section id="contact" className="bv-section">
                    <div className="bv-container grid gap-10 lg:grid-cols-[0.75fr_1.25fr]">
                        <SectionHeading eyebrow="Contact" title="Start a conversation." copy="Send a message to the team." />
                        <form className="grid gap-4 md:grid-cols-2" onSubmit={submit}>
                            {flash.success && <p className="md:col-span-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{flash.success}</p>}
                            {flash.error && <p className="md:col-span-2 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{flash.error}</p>}
                            {([
                                ['first_name', 'First name'],
                                ['last_name', 'Last name'],
                                ['email', 'Email'],
                                ['subject', 'Subject'],
                            ] as const).map(([name, label]) => (
                                <label key={name} className="text-sm font-semibold">
                                    {label}
                                    <input
                                        className="admin-field mt-2"
                                        type={name === 'email' ? 'email' : 'text'}
                                        value={form.data[name]}
                                        onChange={(event) => form.setData(name, event.target.value)}
                                        aria-invalid={Boolean(form.errors[name])}
                                    />
                                    {form.errors[name] && <span className="mt-1 block text-xs text-red-600">{form.errors[name]}</span>}
                                </label>
                            ))}
                            <label className="text-sm font-semibold md:col-span-2">
                                Message
                                <textarea
                                    className="admin-field mt-2 min-h-36"
                                    value={form.data.message}
                                    onChange={(event) => form.setData('message', event.target.value)}
                                    aria-invalid={Boolean(form.errors.message)}
                                />
                                {form.errors.message && <span className="mt-1 block text-xs text-red-600">{form.errors.message}</span>}
                            </label>
                            <div className="md:col-span-2">
                                <button type="submit" className="bv-button bv-button-primary" disabled={form.processing}>
                                    {form.processing ? 'Sending…' : 'Send message'}
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <CTASection title="Let’s support your next step." />
            </div>
        </PublicLayout>
    );
}
