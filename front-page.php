<?php get_header(); ?>

<main>

    <section id="hero-banner">
        <?php
        // Logo inline, damit der Schriftzug per CSS eingefärbt werden kann
        $b7_logo = file_get_contents(get_template_directory() . '/assets/img/logo_255x331.svg');
        $b7_logo = preg_replace('/^<\?xml[^>]*>\s*/', '', $b7_logo);
        echo str_replace('<svg id="a"', '<svg id="hero-banner-logo" role="img" aria-label="Blumenthal 7"', $b7_logo);
        ?>

        <?php
        $b7_cta = array(
            'member' => array(b7_cta_url('b7_member_url', array('mitglied-werden')), 'Mitglied werden'),
            'donate' => array(b7_cta_url('b7_donate_url', array('spenden', 'unterstutzen', 'unterstuetzen')), 'Jetzt spenden'),
        );
        ?>
        <div id="hero-cta">
            <?php foreach ($b7_cta as $icon => list($url, $label)) : if ($url) : ?>
                <a class="hero-cta-button" href="<?php echo esc_url($url); ?>">
                    <span class="hero-cta-icon"><?php get_template_part('parts/icon', $icon); ?></span>
                    <span class="hero-cta-label"><?php echo esc_html($label); ?></span>
                </a>
            <?php endif; endforeach; ?>
        </div>

        <div id="hero-sub-banner-1" class="hero-band"><span><?php echo esc_html(get_theme_mod('b7_hero_line1', 'Die Zeche')); ?></span></div>
        <div id="hero-sub-banner-2" class="hero-band"><span><?php echo esc_html(get_theme_mod('b7_hero_line2', 'zum Mitmachen')); ?></span></div>
    </section>

    <?php while (have_posts()) : the_post(); ?>

        <div id="landing-page-content" class="container">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <p><?php echo nl2br(esc_html(get_theme_mod('b7_intro_text', 'Das Industriedenkmal der ehemaligen Zeche Blumenthal 7 verwandelt sich Schritt für Schritt zu einem lebendigen Ort für eine bunte Palette an interessierten Menschen.'))); ?></p>
            <p><b><?php echo esc_html(get_theme_mod('b7_intro_cta', 'Auf vielfältige Art und Weise darfst auch du dich gerne einbringen.')); ?></b></p>
        </div>

        <div class="teaser-container">
            <div id="teaser">
                <?php foreach (b7_teasers() as list($title, $image, $slugs, $cover)) :
                    $url = b7_find_url($slugs); ?>
                    <div class="teaser-box<?php echo $cover ? ' teaser-box-cover' : ''; ?>" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/teaser/' . $image); ?>');">
                        <?php if ($url) : ?>
                            <a href="<?php echo esc_url($url); ?>"><span class="teaser-box-content"><?php echo esc_html($title); ?></span></a>
                        <?php else : ?>
                            <span class="teaser-box-content"><?php echo esc_html($title); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (trim(get_the_content())) : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('container home-content'); ?>>
                <?php the_content(); ?>
            </article>
        <?php endif; ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
