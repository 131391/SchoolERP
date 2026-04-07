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
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', ...defaultTheme.fontFamily.sans],
                headline: ['Manrope', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                label: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                surface: '#f7f9fb',
                'surface-container-low': '#f0f4f7',
                'surface-container-lowest': '#ffffff',
                'surface-container-high': '#e3e9ed',
                'surface-container-highest': '#dce4e8',
                'on-surface': '#2c3437',
                'on-surface-variant': '#596064',
                primary: '#545f74',
                'on-primary': '#f8f8ff',
                'primary-container': '#d8e3fb',
                'on-primary-container': '#475266',
                tertiary: '#005bc4',
                'tertiary-container': '#4388fd',
                'on-tertiary-container': '#000311',
                'outline-variant': '#acb3b7',
                outline: '#747c80',
                error: '#a83836',
                'error-container': '#fa746f',
                'surface-tint': '#545f74',
            },
            boxShadow: {
                'ambient': '0 20px 40px rgba(44, 52, 55, 0.06)',
            },
        },
    },

    plugins: [forms],
};
