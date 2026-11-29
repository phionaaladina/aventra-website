/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js'],
    theme: {
        extend: {
            colors: {
                ink: '#168f98',
                teal: '#168f98',
                gold: '#efc33a',
                cream: '#f8f7f2',
                muted: '#466267',
                mist: '#edf3f0',
                sun: '#ffd230',
                sand: '#fff5d1',
                umber: '#594506',
            },
            fontFamily: {
                sans: ['"Aventra Sans"', '"DM Sans"', 'sans-serif'],
                heading: ['Montserrat', '"Aventra Sans"', '"DM Sans"', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
