<?php
/*
Template Name: Unterseite mit Banner
*/

get_header(); ?>

<main>

    <?php while (have_posts()) : the_post(); ?>

        <section id="site-banner"<?php if (has_post_thumbnail()) : ?> style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(null, 'full')); ?>');"<?php endif; ?>>
            <div id="site-banner-content"></div>
            <div class="color-band" id="site-sub-banner-1"></div>
            <div class="color-band" id="site-sub-banner-2">
                <span><?php the_title(); ?></span>
            </div>
        </section>

        <section class="container" id="text-block">
            <div>
                <?php the_content(); ?>
            </div>
        </section>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
