import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        // Paths gốc của Laravel (giữ nguyên)
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        
        // Thêm paths cho JS/Vue (nếu dùng, tránh lỗi sau này)
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
        
        // Thêm paths cho admin subfolder (nếu views admin ở resources/views/admin/)
        './resources/views/admin/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
