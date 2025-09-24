const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')

mix.js('resources/js/web/web.js', 'public/js')
   .js('resources/js/admin/pages/video.js', 'public/js/admin')
   .js('resources/js/admin/components/daterangepicker.js', 'public/js/admin/components')
   .js('resources/js/admin/admin.js', 'public/js')

   .sass('resources/sass/web/web.scss', 'public/css')
   .sass('resources/sass/admin/admin.scss', 'public/css')
