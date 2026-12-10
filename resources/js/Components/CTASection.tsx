import { PublicLink } from './PublicButton';

export default function CTASection({
    eyebrow = 'Start a project',
    title = 'Ready to become unmistakable?',
}: {
    eyebrow?: string;
    title?: string;
}) {
    return (
        <section className="bv-section bg-[#ff5e3a]">
            <div className="bv-container">
                <p className="bv-eyebrow mb-5">{eyebrow}</p>
                <div className="grid items-end gap-8 md:grid-cols-[1fr_auto]">
                    <h2 className="bv-heading max-w-5xl">{title}</h2>
                    <PublicLink href="/#contact" variant="secondary" className="shrink-0">
                        Get in touch <span aria-hidden="true">↗</span>
                    </PublicLink>
                </div>
            </div>
        </section>
    );
}
