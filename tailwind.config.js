const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary-dark': '#283618',
                'primary-green': '#606c38',
                'background-light': '#fefae0',
                'accent-orange': '#dda15e',
                'accent-brown': '#bc6c25',
            }
        },
    },

    plugins: [require('@tailwindcss/forms')],
};