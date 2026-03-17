<?php
get_header();
?>
<section class="section section--content">
    <div class="container posts-grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('post-card'); ?>>
                    <a class="post-card__link" href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-card__image"><?php the_post_thumbnail('large'); ?></div>
                        <?php endif; ?>
                        <div class="post-card__content">
                            <p class="post-card__meta"><?php echo esc_html(get_the_date()); ?></p>
                            <h2><?php the_title(); ?></h2>
                            <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
            <div class="pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <article class="post-card post-card--empty">
                <h2><?php esc_html_e('No content found', 'business-landing'); ?></h2>
                <p><?php esc_html_e('Start publishing posts or create a page and assign it as the homepage.', 'business-landing'); ?></p>
            </article>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
