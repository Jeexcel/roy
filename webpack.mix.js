import mix from 'laravel-mix';

mix.js('resources/js/app.js', 'public/assets/js')
   .sass('resources/sass/app.scss', 'public/assets/css')
   .copyDirectory('vendor/tinymce/tinymce', 'public/js/tinymce');