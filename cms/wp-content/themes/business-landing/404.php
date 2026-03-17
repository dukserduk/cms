<?php
get_header();
?>
<section class="section section--content">
    <div class="container narrow-content not-found">
        <p class="eyebrow"><?php esc_html_e('404 Error', 'business-landing'); ?></p>
        <h1><?php esc_html_e('Page not found', 'business-landing'); ?></h1>
        <p><?php esc_html_e('The page you were looking for does not exist or has moved.', 'business-landing'); ?></p>
        <a class="button button--primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to homepage', 'business-landing'); ?></a>
    </div>
</section>
<?php
get_footer();
