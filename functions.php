<?php

function b7_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('editor-styles');
    add_editor_style(array('css/lato.css', 'css/styles.css'));

    register_nav_menus(array(
        'b7_main-menu' => 'Main Menu',
        'b7_footer-menu' => 'Footer Menu'
    ));
}

add_action('after_setup_theme', 'b7_setup');

function b7_load_scripts() {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    wp_enqueue_style('lato-font', $uri . '/css/lato.css', array(), filemtime($dir . '/css/lato.css'));
    wp_enqueue_style('b7-style', get_stylesheet_uri());
    wp_enqueue_style('b7-custom-style', $uri . '/css/styles.css', array(), filemtime($dir . '/css/styles.css'));

    wp_enqueue_script('b7-custom-js', $uri . '/js/main.js', array(), filemtime($dir . '/js/main.js'), true);

    // Logo-Physik wird nur registriert und vom Shortcode [b7_logo_animation] geladen
    wp_register_script('b7-matter', $uri . '/libs/js/matter.js', array(), '0.20.0', true);
    wp_register_script('b7-logo-physics', $uri . '/js/logo-physics.js', array('b7-matter'), filemtime($dir . '/js/logo-physics.js'), true);
    wp_localize_script('b7-logo-physics', 'b7Theme', array(
        'logos' => array(
            $uri . '/assets/logo/logo2.png',
            $uri . '/assets/logo/logo3.png',
            $uri . '/assets/logo/logo4.png',
            $uri . '/assets/logo/logo5.png',
        ),
    ));
}

add_action('wp_enqueue_scripts', 'b7_load_scripts');

/**
 * Gibt Links als <ul> aus; Einträge ohne Ziel werden ausgelassen.
 */
function b7_link_list($links, $class) {
    echo '<ul class="' . esc_attr($class) . '">';
    foreach ($links as $label => $url) {
        if ($url) {
            echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
        }
    }
    echo '</ul>';
}

/**
 * Ziele von Kontakt, Datenschutz und Impressum – für die Fallbacks von Haupt- und Footer-Menü.
 */
function b7_legal_links() {
    return array(
        'Kontakt' => b7_find_url(array('kontakt', 'impressum')),
        'Datenschutz' => get_privacy_policy_url() ?: b7_find_url(array('datenschutz', 'datenschutzerklaerung', 'datenschutzerklaerung-2')),
        'Impressum' => b7_find_url(array('impressum')),
    );
}

/**
 * Fallback für das Hauptmenü, solange unter Design → Menüs keins zugewiesen ist:
 * dieselben Einträge wie das Menü der React-Version.
 */
function b7_main_menu_fallback() {
    b7_link_list(array_merge(array(
        'Home' => home_url('/'),
        'Mitglied werden' => get_theme_mod('b7_member_url') ?: b7_find_url(array('mitglied-werden')),
        'Spenden' => get_theme_mod('b7_donate_url') ?: b7_find_url(array('spenden', 'unterstutzen', 'unterstuetzen')),
    ), b7_legal_links()), 'menu-list');
}

/**
 * Logo-Animation als Shortcode, z. B. für die Seite „Vision“: [b7_logo_animation]
 */
function b7_logo_animation_shortcode() {
    wp_enqueue_script('b7-logo-physics');
    return '<canvas class="b7-logo-canvas"></canvas>';
}

add_shortcode('b7_logo_animation', 'b7_logo_animation_shortcode');

/**
 * Einstellungen unter Design → Customizer → „Blumenthal 7“
 */
function b7_customize_register($wp_customize) {
    $wp_customize->add_section('b7_settings', array(
        'title' => 'Blumenthal 7',
        'priority' => 30,
    ));

    $fields = array(
        'b7_hero_line1' => array('Startseite: Band 1 (blau)', 'Die Zeche', 'text'),
        'b7_hero_line2' => array('Startseite: Band 2 (pink)', 'zum Mitmachen', 'text'),
        'b7_member_url' => array('Link „Mitglied werden“', '', 'url'),
        'b7_donate_url' => array('Link „Jetzt spenden“', '', 'url'),
        'b7_intro_text' => array('Startseite: Einleitungstext', 'Das Industriedenkmal der ehemaligen Zeche Blumenthal 7 verwandelt sich Schritt für Schritt zu einem lebendigen Ort für eine bunte Palette an interessierten Menschen.', 'textarea'),
        'b7_intro_cta' => array('Startseite: Einleitung, fett', 'Auf vielfältige Art und Weise darfst auch du dich gerne einbringen.', 'text'),
        'b7_facebook_url' => array('Facebook-Seite', 'https://www.facebook.com/Blumenthal7', 'url'),
        'b7_instagram_url' => array('Instagram-Profil', 'https://www.instagram.com/blumenthal7ev/', 'url'),
    );

    foreach ($fields as $id => list($label, $default, $type)) {
        $wp_customize->add_setting($id, array(
            'default' => $default,
            'sanitize_callback' => array('url' => 'esc_url_raw', 'textarea' => 'sanitize_textarea_field')[$type] ?? 'sanitize_text_field',
        ));
        $wp_customize->add_control($id, array(
            'label' => $label,
            'section' => 'b7_settings',
            'type' => $type,
        ));
    }
}

add_action('customize_register', 'b7_customize_register');

/**
 * Erste veröffentlichte Seite zu einer Liste von Slugs – unabhängig davon, unter welcher
 * Elternseite sie liegt (get_page_by_path findet nur den vollen Pfad).
 * „category:slug“ verweist auf ein Kategorie-Archiv.
 */
function b7_find_url($slugs) {
    foreach ((array) $slugs as $slug) {
        if (strpos($slug, 'category:') === 0) {
            $category = get_category_by_slug(substr($slug, 9));
            if ($category) {
                return get_category_link($category);
            }
            continue;
        }

        $pages = get_posts(array(
            'name' => $slug,
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => 1,
        ));
        if ($pages) {
            return get_permalink($pages[0]);
        }
    }

    return '';
}

/**
 * Ziel der gelben Buttons auf der Startseite: Link aus dem Customizer, sonst die Seite
 * mit dem passenden Slug. Fehlt beides, sehen nur Admins den Button – er führt dann
 * direkt zum Customizer-Feld, Besucher bekommen keinen toten Link.
 */
function b7_cta_url($setting, $page_slugs) {
    $url = get_theme_mod($setting);
    if ($url) {
        return $url;
    }

    $url = b7_find_url($page_slugs);
    if ($url) {
        return $url;
    }

    if (current_user_can('customize')) {
        return admin_url('customize.php?autofocus[control]=' . $setting);
    }

    return '';
}

/**
 * Die sechs Kacheln der Startseite: Titel, Bild, mögliche Ziel-Slugs und ob das Bild
 * die Kachel ganz füllt („cover“) oder hochkant mittig sitzt.
 */
function b7_teasers() {
    return array(
        array('Vision', 't1-vision.jpg', array('vision', 'die-idee'), false),
        array('Umbauarbeiten', 't2-umbau.jpg', array('umbauarbeiten', 'category:schichtbuch', 'wachbuch'), true),
        array('Veranstaltungen', 't3-veranstaltungen.jpg', array('veranstaltungen', 'kalender'), false),
        array('Fotogalerie', 't4-fotogallerie.jpg', array('fotogalerie', 'bilder', 'impressionen'), false),
        array('Virtueller Rundgang', 't5-rundgang.jpg', array('rundgang'), true),
        array('Kooperationspartner:innen', 't6-kooperation.jpg', array('kooperationspartner_innen', 'unterstuetzer'), false),
    );
}

/**
 * Fallback für das Footer-Menü, solange unter Design → Menüs keins zugewiesen ist.
 */
function b7_footer_menu_fallback() {
    b7_link_list(b7_legal_links(), 'footer-menu');
}

/**
 * Block-Vorlage „Teaser-Raster“ (im Editor unter Vorlagen → Blumenthal 7)
 */
function b7_register_patterns() {
    register_block_pattern_category('b7', array('label' => 'Blumenthal 7'));

    register_block_pattern('b7/teaser-raster', array(
        'title' => 'Teaser-Raster',
        'description' => 'Sechs Kacheln im Raster, wie auf der Startseite.',
        'categories' => array('b7', 'featured'),
        'keywords' => array('teaser', 'kacheln', 'raster', 'startseite', 'blumenthal'),
        'content' => file_get_contents(get_template_directory() . '/patterns/teaser-raster.html'),
    ));
}

add_action('init', 'b7_register_patterns');
