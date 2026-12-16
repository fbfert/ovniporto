import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import { renderToString } from 'react-dom/server';
import { setActiveLocale } from '@/i18n';
import { registerAllLocales } from '@/i18n/all';
import { pageTitle } from '@/lib/title';
import { resolvePage } from '@/lib/pages';

registerAllLocales();

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        title: pageTitle,
        resolve: resolvePage,
        // renderToString runs right after setup and is synchronous, so no other request can change
        // the language in the middle of this render.
        setup: ({ App, props }) => {
            setActiveLocale(props.initialPage.props.locale);
            return <App {...props} />;
        },
    }),
);
