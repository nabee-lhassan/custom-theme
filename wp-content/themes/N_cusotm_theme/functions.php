<?php
function mytheme_assets() {
    wp_enqueue_style('main-style', get_stylesheet_uri());
    wp_enqueue_style('basic.css', get_template_directory_uri() . '/assets/css/basic.css');

     // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    );

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(), null, true
    );

    wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/main.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'mytheme_assets');


add_theme_support('menus');
add_theme_support('post-thumbnails');
add_theme_support('title-tag');


register_nav_menus([
    'main-menu' => __('Main Menu'),
    // Footer Menus
    'footer_menu_1' => __('Footer Menu 1'),
    'footer_menu_2' => __('Footer Menu 2'),
]);

