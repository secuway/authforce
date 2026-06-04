const mix = require('laravel-mix');

mix.js('resources/react/js/main.jsx', 'public/react/app.js')
    .react()
    .sass('resources/react/sass/app.scss', 'public/file-sender/css')
    .css('resources/react/css/app.css', 'public/file-sender/css')
    .sourceMaps();
