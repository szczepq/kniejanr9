<?php
function kneia_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Menu Główne', 'kneia'),
    ));
}
add_action('after_setup_theme', 'kneia_setup');

function kneia_scripts() {
    wp_enqueue_style('kneia-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'kneia_scripts');
