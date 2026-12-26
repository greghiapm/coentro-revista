import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php', './app/Enums/*.php'],
    // Montadas no Blade a partir do nome da toalha
    safelist: ['toalha-verde', 'toalha-azul', 'toalha-rosa', 'toalha-amarela'],
    theme: {
        extend: {
            colors: {
                coentro: { DEFAULT: '#0B5D3B', escuro: '#084A2F' },
                folha: '#7CC35A',
                beterraba: { DEFAULT: '#B5174F', escuro: '#8E1148' },
                milho: '#FFC72C',
                anil: '#1F4FA3',
                louca: { DEFAULT: '#E6F0ED', escuro: '#C6D8D2' },
                tinta: '#17301F',
            },
            fontFamily: {
                sans: ['"Albert Sans Variable"', ...defaultTheme.fontFamily.sans],
                cartaz: ['"Lilita One"', ...defaultTheme.fontFamily.sans],
            },
            typography: {
                DEFAULT: {
                    css: {
                        '--tw-prose-body': '#17301F',
                        '--tw-prose-headings': '#0B5D3B',
                        '--tw-prose-bold': '#17301F',
                        '--tw-prose-links': '#B5174F',
                        '--tw-prose-bullets': '#0B5D3B',
                        '--tw-prose-quotes': '#17301F',
                        maxWidth: '66ch',
                        'h2, h3': { fontFamily: '"Lilita One"', fontWeight: '400', lineHeight: '1.15' },
                        blockquote: { fontStyle: 'normal', fontWeight: '500', borderLeft: '0', backgroundColor: '#FFC72C', padding: '1rem 1.25rem' },
                        'blockquote p:first-of-type::before': { content: 'none' },
                        'blockquote p:last-of-type::after': { content: 'none' },
                    },
                },
            },
        },
    },
    plugins: [forms, typography],
};
