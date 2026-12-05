import '@fontsource-variable/playfair-display';
import '@fontsource/poppins/400.css';
import '@fontsource/poppins/500.css';
import '@fontsource/poppins/600.css';
import '@fontsource/poppins/700.css';

import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';

const paginas = import.meta.glob('./Pages/**/*.jsx');

createInertiaApp({
    title: (titulo) => (titulo ? `${titulo} · LookJeans` : 'LookJeans · Moda plus size'),
    resolve: (nome) => paginas[`./Pages/${nome}.jsx`](),
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: { color: '#8e2f45' },
});
