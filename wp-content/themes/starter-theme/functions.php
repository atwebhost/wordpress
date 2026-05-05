<?php

function starter_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'starter-theme'),
    ]);
}
add_action('after_setup_theme', 'starter_theme_setup');

function starter_theme_assets(): void
{
    wp_enqueue_style('starter-theme-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'starter_theme_assets');
