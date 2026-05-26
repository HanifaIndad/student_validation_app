// assets/js/tailwind.config.js
// Must be loaded AFTER the Tailwind CDN script tag.

tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                'primary':          '#9d4edd',
                'background-light': '#0a0a0c',
                'background-dark':  '#050507',
                'card-dark':        '#121217',
                'neon-purple':      '#bc00dd',
                'neon-green':       '#39ff14',
                'neon-blue':        '#00f3ff',
                'neon-orange':      '#ff6d00',
                'gritty-gray':      '#1a1a1e',
            },
            fontFamily: {
                display: ['Inter',    'sans-serif'],
                brand:   ['Orbitron', 'sans-serif'],
                accent:  ['Bangers',  'cursive'],
            },
            borderRadius: {
                DEFAULT: '0px',
                lg:      '2px',
                xl:      '4px',
                full:    '9999px',
            },
        },
    },
};
