import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: '#B5733A',
                'primary-dark': '#8A5229',
                secondary: '#E3DCD6',
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                heading: ['"Poppins"', ...defaultTheme.fontFamily.sans],
            },
            letterSpacing: {
                tight: '-0.02em',
            },
        },
    },

    plugins: [forms],
};
