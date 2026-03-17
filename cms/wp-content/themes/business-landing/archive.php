<?php
get_header();
?>
<section class="section section--content">
    <div class="container">
        <header class="archive-header">
            <h1><?php the_archive_title(); ?></h1>
            <div class="archive-description"><?php the_archive_description(); ?></div>
        </header>
        <div class="posts-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('post-card'); ?>>
                        <a class="post-card__link" href="<?php the_permalink(); ?>">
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
                <p><?php esc_html_e('There are no posts to show yet.', 'business-landing'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
get_footer();
