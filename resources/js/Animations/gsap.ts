import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

let registered = false;

export function registerGsapPlugins(): void {
    if (typeof window === 'undefined' || registered) return;
    gsap.registerPlugin(ScrollTrigger);
    registered = true;
}

export function createPageContext(
    scope: string | HTMLElement,
    build: () => void,
): gsap.Context | null {
    if (typeof window === 'undefined') return null;
    registerGsapPlugins();

    const context = gsap.context(() => build(), scope);
    return context;
}

export function revealSections(scope: string | HTMLElement): gsap.Context | null {
    if (typeof window === 'undefined' || prefersReducedMotion()) return null;
    registerGsapPlugins();

    return gsap.context(() => {
        gsap.utils.toArray<HTMLElement>('[data-gsap-reveal]').forEach((element) => {
            gsap.fromTo(
                element,
                { autoAlpha: 0, y: 32 },
                {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 82%',
                        once: true,
                    },
                },
            );
        });

        gsap.utils.toArray<HTMLElement>('[data-gsap-image]').forEach((element) => {
            gsap.fromTo(
                element,
                { clipPath: 'inset(12% 0 12% 0)', autoAlpha: 0 },
                {
                    clipPath: 'inset(0% 0 0% 0)',
                    autoAlpha: 1,
                    duration: 1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 88%',
                        once: true,
                    },
                },
            );
        });
    }, scope);
}

export function prefersReducedMotion(): boolean {
    return typeof window !== 'undefined'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}
