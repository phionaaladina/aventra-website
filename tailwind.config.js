import plugin from 'tailwindcss/plugin';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js'],
    theme: {
        extend: {
            /* The brand colours and fonts come from CSS variables (resources/css/app.css), so the admin can change them */
            colors: {
                ink: 'var(--ink)',
                teal: 'var(--teal)',
                gold: 'var(--gold)',
                cream: 'var(--cream)',
                muted: 'var(--muted)',
                mist: '#edf3f0',
                sun: '#ffd230',
                sand: '#fff5d1',
                umber: '#594506',
            },
            fontFamily: {
                sans: ['var(--font-body)'],
                heading: ['var(--font-heading)'],
            },
            fontSize: {
                body: 'var(--body-size)',
            },
        },
    },
    plugins: [
        /* heading-size-[1.75rem]: a heading size that grows or shrinks with the admin's "Heading size" setting */
        plugin(({ matchUtilities }) => {
            matchUtilities(
                { 'heading-size': (value) => ({ fontSize: `calc(${value} * var(--heading-scale, 1))` }) },
                { type: 'length' },
            );
        }),
    ],
};
