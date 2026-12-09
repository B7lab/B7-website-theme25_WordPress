<?php get_header(); ?>

<main class="container">

    <?php the_archive_title('<h1>', '</h1>'); ?>
    <?php the_archive_description('<div class="archive-description">', '</div>'); ?>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p class="post-meta">Veröffentlicht am <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time></p>
            <?php the_excerpt(); ?>
        </article>

    <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p>Keine Beiträge gefunden.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
