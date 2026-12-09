<?php get_header(); ?>

<main class="container">

    <?php while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h1 class="page-title"><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
