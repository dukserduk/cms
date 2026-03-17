<?php
if (! defined('ABSPATH')) {
    exit;
}

function business_landing_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'business-landing'),
        'footer'  => __('Footer Menu', 'business-landing'),
    ]);
}
add_action('after_setup_theme', 'business_landing_setup');

function business_landing_enqueue_assets(): void
{
    $theme = wp_get_theme();

    wp_enqueue_style(
        'business-landing-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'business-landing-style',
        get_stylesheet_uri(),
        [],
        $theme->get('Version')
    );

    wp_enqueue_style(
        'business-landing-theme',
        get_template_directory_uri() . '/assets/css/theme.css',
        ['business-landing-style'],
        $theme->get('Version')
    );

    wp_enqueue_script(
        'business-landing-theme',
        get_template_directory_uri() . '/assets/js/theme.js',
        [],
        $theme->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'business_landing_enqueue_assets');

function business_landing_customize_excerpt_more(string $more): string
{
    if (is_admin()) {
        return $more;
    }

    return '…';
}
add_filter('excerpt_more', 'business_landing_customize_excerpt_more');

function business_landing_fallback_menu(): void
{
    echo '<ul class="nav-menu">';
    echo '<li><a href="#services">' . esc_html__('Services', 'business-landing') . '</a></li>';
    echo '<li><a href="#about">' . esc_html__('About', 'business-landing') . '</a></li>';
    echo '<li><a href="#contact">' . esc_html__('Contact', 'business-landing') . '</a></li>';
    echo '</ul>';
}
