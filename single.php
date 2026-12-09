<?php get_header(); ?>

<main class="container" id="post-content">

    <?php while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="post-header">
                <h1><?php the_title(); ?></h1>
                <p class="post-meta">Veröffentlicht am <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time> von <?php the_author(); ?></p>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <figure class="post-image">
                    <?php the_post_thumbnail('large'); ?>
                    <?php if (get_the_post_thumbnail_caption()) : ?>
                        <figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <div class="post-body">
                <?php the_content(); ?>
            </div>

            <footer class="post-footer">
                <p>Kategorie: <?php the_category(', '); ?></p>
                <?php the_tags('<p>Tags: ', ', ', '</p>'); ?>
            </footer>
        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
