import { Head } from '@inertiajs/react';
import PublicLayout from '../../Layouts/Public/PublicLayout';

type Props = {
    policy: 'privacy' | 'terms';
    seo: { title: string; description: string };
};

const privacySections = [
    ['Introduction', 'Daudsusu Bank ("we", "our", "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our services.'],
    ['Information We Collect', 'We may collect personal information including name, contact details, identification documents, financial information and transaction history, and device or usage data when you access our digital services.'],
    ['How We Use Your Information', 'We use your information to provide and improve banking services, verify identity, prevent fraud, comply with legal and regulatory requirements, and communicate about accounts and services.'],
    ['Data Security', 'We implement security measures including encryption, access controls, and regular security audits to protect personal information.'],
    ['Your Rights', 'You may request access to your personal data, request correction of inaccurate information, object to certain processing activities, or request deletion where applicable.'],
    ['Changes to This Policy', 'We may update this policy periodically. The updated version will be indicated by a new "Last Updated" date.'],
    ['Contact Us', 'For questions about this policy or your personal data, contact dpo@daudsusu.com or visit a branch.'],
];

const termsSections = [
    ['Acceptance of Terms', 'By accessing or using Daudsusu Bank’s services, you agree to be bound by these Terms and Conditions.'],
    ['Account Terms', 'You must be at least 18 years old to open an account, maintain account credential confidentiality, and provide accurate and complete information.'],
    ['Services', 'Daudsusu Bank provides savings and current accounts, loans and credit facilities, money transfer services, and online banking services.'],
    ['Fees and Charges', 'Applicable fees and charges are disclosed before use. The organization reserves the right to modify fees with prior notice.'],
    ['Limitation of Liability', 'Daudsusu Bank is not liable for indirect, incidental, or consequential damages arising from use of its services.'],
    ['Amendments', 'These terms may be modified at any time. Continued use of services constitutes acceptance of modified terms.'],
    ['Governing Law', 'These terms are governed by and construed in accordance with the laws of Ghana.'],
    ['Contact Information', 'For questions, contact support@daudsusu.com or visit a branch.'],
];

export default function Policy(props: Props) {
    const sections = props.policy === 'privacy' ? privacySections : termsSections;
    const title = props.policy === 'privacy' ? 'Privacy Policy' : 'Terms and Conditions';

    return (
        <PublicLayout>
            <Head title={props.seo.title}>
                <meta name="description" content={props.seo.description} />
            </Head>
            <section className="bv-section border-b border-black/10">
                <div className="bv-container">
                    <p className="bv-eyebrow mb-7">Legal</p>
                    <h1 className="bv-heading">{title}</h1>
                    <p className="bv-copy mt-5">Last Updated: June 2023</p>
                </div>
            </section>
            <section className="bv-section">
                <div className="bv-container max-w-4xl">
                    <div className="divide-y divide-black/10">
                        {sections.map(([heading, copy], index) => (
                            <section key={heading} className="grid gap-4 py-8 md:grid-cols-[160px_1fr]">
                                <p className="text-xs font-bold tracking-[0.14em] text-black/40">{String(index + 1).padStart(2, '0')}</p>
                                <div>
                                    <h2 className="text-2xl font-bold tracking-tight">{heading}</h2>
                                    <p className="bv-copy mt-3">{copy}</p>
                                </div>
                            </section>
                        ))}
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
