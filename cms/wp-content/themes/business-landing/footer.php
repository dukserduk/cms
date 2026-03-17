</main>
<footer class="site-footer" id="contact">
    <div class="container site-footer__grid">
        <div>
            <h2><?php bloginfo('name'); ?></h2>
            <p><?php echo esc_html(get_bloginfo('description')); ?></p>
        </div>
        <div>
            <h3><?php esc_html_e('Contact', 'business-landing'); ?></h3>
            <p><?php esc_html_e('hello@example.com', 'business-landing'); ?></p>
            <p><?php esc_html_e('+1 (555) 123-4567', 'business-landing'); ?></p>
        </div>
        <div>
            <h3><?php esc_html_e('Follow', 'business-landing'); ?></h3>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-menu',
                'fallback_cb'    => false,
            ]);
            ?>
        </div>
    </div>
    <div class="site-footer__bottom container">
        <p>© <span id="current-year"><?php echo esc_html(wp_date('Y')); ?></span> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'business-landing'); ?></p>
    </div>
    <?php wp_footer(); ?>
</footer>
</body>
</html>
