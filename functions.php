<?php
// Theme setup
function fashion_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'fashion_theme_setup');

// Enqueue styles
// Enqueue styles
function fashion_enqueue_styles() {
    wp_enqueue_style('fashion-style', get_stylesheet_uri());
    wp_enqueue_style('fashion-custom', get_template_directory_uri() . '/css/style.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'fashion_enqueue_styles');

// Add ACF options page support
if(function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Site Settings',
        'menu_title' => 'Site Settings',
        'menu_slug' => 'site-settings',
        'capability' => 'edit_posts',
        'redirect' => false
    ));
}
?>