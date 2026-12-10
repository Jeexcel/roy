import { useEffect, useRef } from 'react';
import gsap from 'gsap';
import type { RefObject } from 'react';
import { createPageContext, revealSections } from './gsap';

export default function useGsapContext(
    scopeRef: RefObject<HTMLElement | null>,
    reveal = true,
): void {
    const contextRef = useRef<gsap.Context | null>(null);

    useEffect(() => {
        if (!scopeRef.current) return;

        contextRef.current = reveal
            ? revealSections(scopeRef.current)
            : createPageContext(scopeRef.current, () => {});

        return () => {
            contextRef.current?.revert();
            contextRef.current = null;
        };
    }, [scopeRef, reveal]);
}
