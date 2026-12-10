import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import type { ResolvedComponent } from '@inertiajs/react';
import ReactDOMServer from 'react-dom/server';
import { createElement } from 'react';
import type { ReactElement } from 'react';

const pages = import.meta.glob('./Pages/**/*.tsx') as Record<
    string,
    () => Promise<{ default: ResolvedComponent }>
>;

createServer((page) =>
    createInertiaApp({
        page,
        // Inertia v3's render type conflicts with React 19's overloaded server renderer.
        // @ts-expect-error The runtime render contract accepts a ReactElement.
        render: (element: ReactElement) => ReactDOMServer.renderToString(element),
        resolve: async (name) => {
            const page = await pages[`./Pages/${name}.tsx`]();
            return page.default;
        },
        setup: ({ App, props }) => createElement(App, props),
    }),
);
