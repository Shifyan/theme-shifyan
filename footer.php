<?php
/**
 * Footer.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_phone = fc_option('fc_footer_phone', '(0274) 422-1986');
$fc_email = fc_option('fc_footer_email', 'fresh_consultant@yahoo.com');
?>
</main>

<footer class="site-footer" id="kontak">
    <div class="container site-footer__inner">
        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <img class="site-footer__logo" src="<?php echo esc_url(fc_option_image('fc_footer_logo', 'logo-white.png')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="236" height="108" loading="lazy">

                <p class="site-footer__company"><?php echo esc_html(fc_option('fc_footer_company', 'PT FRESH GALANG MANDIRI')); ?></p>

                <hr class="site-footer__rule">

                <address class="site-footer__address"><?php echo nl2br(esc_html(fc_option('fc_footer_address', ''))); ?></address>

                <hr class="site-footer__rule">

                <div class="site-footer__badges">
                    <div class="site-footer__badge-group">
                        <p class="site-footer__badge-label"><?php echo esc_html(fc_option('fc_footer_registered', 'Terdaftar di')); ?></p>
                        <figure class="site-footer__badge">
                            <img src="<?php echo esc_url(fc_option_image('fc_badge_alpk3', 'badge-alpk3.png')); ?>" alt="ALPK3" loading="lazy">
                        </figure>
                    </div>

                    <div class="site-footer__badge-group">
                        <p class="site-footer__badge-label"><?php echo esc_html(fc_option('fc_footer_certified', 'Tersertifikasi')); ?></p>
                        <div class="site-footer__badge-row">
                            <figure class="site-footer__badge">
                                <img src="<?php echo esc_url(fc_option_image('fc_badge_iso_9001', 'badge-iso-9001.png')); ?>" alt="ISO 9001" loading="lazy">
                            </figure>
                            <figure class="site-footer__badge">
                                <img src="<?php echo esc_url(fc_option_image('fc_badge_iso_45001', 'badge-iso-45001.png')); ?>" alt="ISO 45001" loading="lazy">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="site-footer__col" aria-label="<?php esc_attr_e('Navigasi footer', 'fresh-consultant'); ?>">
                <h2 class="site-footer__heading"><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h2>
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'site-footer__list',
                    'fallback_cb'    => 'fc_menu_fallback',
                    'depth'          => 1,
                ]);
                ?>
            </nav>

            <div class="site-footer__col">
                <h2 class="site-footer__heading"><?php echo esc_html(fc_option('fc_footer_help', 'Butuh bantuan?')); ?></h2>
                <ul class="site-footer__contacts">
                    <li>
                        <span class="site-footer__contact-icon"><?php echo fc_icon('phone'); ?></span>
                        <span>
                            <span class="site-footer__contact-label"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></span>
                            <a class="site-footer__contact-value" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $fc_phone)); ?>"><?php echo esc_html($fc_phone); ?></a>
                        </span>
                    </li>
                    <li>
                        <span class="site-footer__contact-icon"><?php echo fc_icon('mail'); ?></span>
                        <span>
                            <span class="site-footer__contact-label"><?php esc_html_e('Email', 'fresh-consultant'); ?></span>
                            <a class="site-footer__contact-value" href="mailto:<?php echo esc_attr($fc_email); ?>"><?php echo esc_html($fc_email); ?></a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="site-footer__rule site-footer__rule--bottom">

        <div class="site-footer__bottom">
            <p class="site-footer__copyright"><?php echo esc_html(fc_option('fc_footer_copyright', '')); ?></p>
            <ul class="site-footer__socials">
                <?php foreach (fc_social_networks() as $fc_key => $fc_network) : ?>
                    <?php $fc_url = fc_option("fc_social_{$fc_key}"); ?>
                    <?php if ($fc_url === '') : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <li>
                        <a class="site-footer__social" href="<?php echo esc_url($fc_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($fc_network['label']); ?>">
                            <?php echo fc_icon_img($fc_network['icon'], 'site-footer__social-icon'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</footer>

<?php get_template_part('template-parts/dialog', null, ['status' => isset($_GET['pendaftaran']) ? sanitize_key(wp_unslash($_GET['pendaftaran'])) : '']); ?>

<?php wp_footer(); ?>
</body>
</html>
