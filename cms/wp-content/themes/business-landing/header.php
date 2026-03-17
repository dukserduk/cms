<?php
if (! defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container site-header__inner">
        <div class="site-branding">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                <p class="site-tagline"><?php bloginfo('description'); ?></p>
            <?php endif; ?>
        </div>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
            <span><?php esc_html_e('Menu', 'business-landing'); ?></span>
        </button>

        <nav id="site-navigation" class="site-navigation" aria-label="<?php esc_attr_e('Primary Navigation', 'business-landing'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => 'business_landing_fallback_menu',
            ]);
            ?>
        </nav>
    </div>
</header>
<main class="site-main">
