<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <header id="main-header">
        <div id="sponsors">
            <p>Gefördert durch</p>
            <div class="sponsor-logos">
                <?php
                $b7_sponsors = array(
                    1 => 'Land Nordrhein-Westfalen',
                    2 => 'Stadt Recklinghausen',
                    3 => 'LWL – Landschaftsverband Westfalen-Lippe',
                    4 => 'Emschergenossenschaft und Lippeverband (EGLV)',
                    5 => 'anstiftung',
                );
                foreach ($b7_sponsors as $i => $name) : ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . "/assets/img/sponsor$i.png"); ?>" alt="<?php echo esc_attr($name); ?>">
                <?php endforeach; ?>
            </div>
        </div>

        <button type="button" class="burger-menu" aria-label="Menü öffnen" aria-controls="main-menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="main-menu" class="menu" aria-label="Hauptmenü">
            <button type="button" class="burger-menu-close" aria-label="Menü schließen">
                <span></span>
                <span></span>
            </button>
            <?php wp_nav_menu(array(
                'theme_location' => 'b7_main-menu',
                'depth' => 3,
                'container' => false,
                'menu_class' => 'menu-list',
                'fallback_cb' => 'b7_main_menu_fallback'
            )); ?>
        </nav>
    </header>
