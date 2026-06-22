<?php

return [
    'show_warnings' => false,
    'orientation' => 'portrait',
    'paper_size' => 'a4',
    'font_dir' => storage_path('fonts/'),
    'font_cache' => storage_path('fonts/'),
    'temp_dir' => sys_get_temp_dir(),
    'chroot' => realpath(base_path()),
    'enable_font_subsetting' => true,
    'enable_php' => true,
    'enable_javascript' => true,
    'enable_remote' => true,
    'dpi' => 300,
    'font_height_ratio' => 1.1,
    'is_html5_parser_enabled' => true,
    'is_font_subsetting_enabled' => true,
    'is_remote_enabled' => true,
    'is_php_enabled' => true,
    'admin_password' => env('DOMPDF_ADMIN_PASSWORD', 'password'),
];
