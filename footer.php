
    <footer id="main-footer">
        <div class="color-band" id="footer-color-band">
            <div id="footer-links">
                <?php wp_nav_menu(array(
                    'theme_location' => 'b7_footer-menu',
                    'depth' => 1,
                    'container' => false,
                    'fallback_cb' => 'b7_footer_menu_fallback'
                )); ?>

                <?php
                $b7_social = array(
                    'Facebook' => array(get_theme_mod('b7_facebook_url', 'https://www.facebook.com/Blumenthal7'), 'facebook-logo_800x800.svg'),
                    'Instagram' => array(get_theme_mod('b7_instagram_url', 'https://www.instagram.com/blumenthal7ev/'), 'instagram-logo_800x800.svg'),
                );
                ?>
                <ul class="social-links">
                    <?php foreach ($b7_social as $name => list($url, $icon)) : if ($url) : ?>
                        <li>
                            <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/' . $icon); ?>" alt="<?php echo esc_attr($name); ?>">
                            </a>
                        </li>
                    <?php endif; endforeach; ?>
                </ul>
            </div>
        </div>
        <div id="footer-copyright">
            <p>&copy; <?php echo date('Y'); ?> Blumenthal 7 e.V. Alle Rechte vorbehalten.</p>
        </div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
