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

function kneia_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Boczny', 'kneia'),
        'id'            => 'sidebar-1',
        'description'   => __('Dodaj widgety tutaj, aby pokazać je w panelu bocznym.', 'kneia'),
        'before_widget' => '<div id="%1$s" class="widget %2$s" style="background: white; padding: 1.5rem; margin-bottom: 2rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 style="margin-top:0; color: #1b2813; border-bottom: 2px solid #c5a059; padding-bottom: 0.5rem; margin-bottom: 1rem; font-family: Playfair Display, serif;">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'kneia_widgets_init');
