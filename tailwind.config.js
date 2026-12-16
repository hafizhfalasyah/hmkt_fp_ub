/**
 * Konfigurasi Tailwind. CSS dikompilasi ke css/output.css sehingga situs tidak lagi memuat
 * cdn.tailwindcss.com (skrip pihak ketiga) di browser pengunjung dan admin.
 *
 * Build ulang setelah mengubah kelas Tailwind di file PHP/JS:
 *   npx tailwindcss@3.4.17 -i css/input.css -o css/output.css --minify
 */
module.exports = {
    content: [
        './*.php',
        './admin/*.php',
        './admin/includes/*.php',
        './admin/assets/*.js',
        './js/*.js',
    ],
    theme: {
        extend: {
            boxShadow: {
                custom: '0 0 30px rgba(0,0,0,0.1), 0 0 10px rgba(0,0,0,0.1)',
            },
            backgroundImage: {
                'about-1': "url('/img/about/about-1.svg')",
                'about-2': "url('/img/about/about-2.svg')",
            },
            keyframes: {
                'infinite-scroll': {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
            },
            animation: {
                'infinite-scroll': 'infinite-scroll 20s linear infinite',
            },
        },
    },
    plugins: [
        function ({ addUtilities }) {
            addUtilities({
                '.text-outline': {
                    'text-shadow': '-2px -2px 0 #fff, 2px -2px 0 #fff, -2px 2px 0 #fff, 2px 2px 0 #fff, -3px -3px 0 #fff, 3px -3px 0 #fff, -3px 3px 0 #fff, 3px 3px 0 #fff',
                },
            });
        },
    ],
};
