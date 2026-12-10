import { useRef } from 'react';
import { Head, useForm, usePage } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import useGsapContext from '../../Animations/useGsapContext';

export default function Contact({
    seo,
}: {
    seo: { title: string; description: string };
}) {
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
        form.post('/send-email', { preserveScroll: true });
    }

    return (
        <PublicLayout>
            <Head title={seo.title}>
                <meta name="description" content={seo.description} />
            </Head>
            <div ref={scopeRef}>
                <section className="bv-section border-b border-black/10">
                    <div className="bv-container">
                        <SectionHeading
                            eyebrow="Contact"
                            title="Start a conversation."
                            copy="Send a message to the Daud Susu team."
                        />
                    </div>
                </section>
                <section className="bv-section">
                    <div className="bv-container grid gap-10 lg:grid-cols-[0.65fr_1.35fr]">
                        <div>
                            <p className="text-sm font-bold uppercase tracking-[0.14em] text-black/50">Direct information</p>
                            <div className="mt-5 space-y-3 text-sm">
                                <p>Denkyira - Upper West Ghana</p>
                                <p>+233 030 222 1923</p>
                                <p>+233 055 189 7263</p>
                                <p>info@daudsusu.com</p>
                            </div>
                        </div>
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
            </div>
        </PublicLayout>
    );
}
