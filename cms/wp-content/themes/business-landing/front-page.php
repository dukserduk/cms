<?php
get_header();

get_template_part('template-parts/sections/hero');
get_template_part('template-parts/sections/trust');
get_template_part('template-parts/sections/features');
get_template_part('template-parts/sections/about');
get_template_part('template-parts/sections/process');
get_template_part('template-parts/sections/pricing');
get_template_part('template-parts/sections/testimonials');
get_template_part('template-parts/sections/faq');
get_template_part('template-parts/sections/cta');

if (have_posts()) :
    while (have_posts()) :
        the_post();
        if (trim((string) get_the_content()) !== '') :
            ?>
            <section class="section section--content">
                <div class="container entry-content">
                    <?php the_content(); ?>
                </div>
            </section>
            <?php
        endif;
    endwhile;
endif;

get_footer();
