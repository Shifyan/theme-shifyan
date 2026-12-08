<?php
/**
 * Header.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_on_dark = is_front_page() || is_post_type_archive('pelatihan') || is_tax() || is_search();
$fc_logo = fc_option_image('fc_header_logo', $fc_on_dark ? 'logo-white.png' : 'logo-color.png');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link visually-hidden" href="#main"><?php esc_html_e('Lewati ke konten', 'fresh-consultant'); ?></a>

<header class="site-header<?php echo $fc_on_dark ? ' site-header--over-hero' : ''; ?>" data-header>
    <div class="container site-header__inner">
        <a class="site-header__brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img class="site-header__logo" src="<?php echo esc_url($fc_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="130" height="68">
            <?php endif; ?>
        </a>

        <nav class="nav" id="site-nav" aria-label="<?php esc_attr_e('Navigasi utama', 'fresh-consultant'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav__list',
                'fallback_cb'    => 'fc_menu_fallback',
                'depth'          => 2,
            ]);
            ?>
            <div class="nav__mobile-actions">
                <a class="btn" href="<?php echo esc_url(fc_option('fc_cta_url', '#kontak')); ?>"><?php echo esc_html(fc_option('fc_cta_label', 'Hubungi Kami')); ?></a>
            </div>
        </nav>

        <form class="header-search" id="header-search" role="search" method="get" action="<?php echo esc_url(get_post_type_archive_link('pelatihan') ?: home_url('/')); ?>" data-header-search>
            <label class="visually-hidden" for="header-search-field"><?php esc_html_e('Cari pelatihan', 'fresh-consultant'); ?></label>
            <?php echo fc_icon_img('search-interface-symbol.png', 'header-search__icon'); ?>
            <input class="header-search__field" type="search" id="header-search-field" name="s" placeholder="<?php echo esc_attr(fc_option('fc_search_placeholder')); ?>" value="<?php echo esc_attr(get_search_query()); ?>">
            <input type="hidden" name="post_type" value="pelatihan">
            <button class="header-search__close" type="button" data-search-close aria-label="<?php esc_attr_e('Tutup pencarian', 'fresh-consultant'); ?>">
                <?php echo fc_icon('close'); ?>
            </button>
            <button class="btn btn--sm header-search__submit" type="submit"><?php echo esc_html(fc_option('fc_search_button')); ?></button>
        </form>

        <div class="site-header__actions">
            <button class="icon-btn site-header__search-toggle" type="button" data-search-toggle aria-label="<?php esc_attr_e('Buka pencarian', 'fresh-consultant'); ?>" aria-expanded="false" aria-controls="header-search">
                <?php echo fc_icon_img('search-interface-symbol.png', 'site-header__search-icon'); ?>
            </button>
            <a class="btn btn--sm site-header__cta" href="<?php echo esc_url(fc_option('fc_cta_url', '#kontak')); ?>"><?php echo esc_html(fc_option('fc_cta_label', 'Hubungi Kami')); ?></a>
            <button class="site-header__burger" type="button" data-nav-toggle aria-label="<?php esc_attr_e('Buka menu', 'fresh-consultant'); ?>" aria-expanded="false" aria-controls="site-nav">
                <span class="site-header__burger-line"></span>
                <span class="site-header__burger-line"></span>
                <span class="site-header__burger-line"></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
