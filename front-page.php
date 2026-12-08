<?php
/**
 * Front page: landing page for the company, not a listing.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();

$fc_archive = get_post_type_archive_link('pelatihan') ?: home_url('/');
$fc_latest = fc_pelatihan_query(['orderby' => 'terbaru'], 3, 1);

get_template_part('template-parts/hero', null, [
    'eyebrow'   => fc_option('fc_hero_eyebrow'),
    'title'     => fc_option('fc_hero_title'),
    'lead'      => fc_option('fc_home_hero_text'),
    'cta_label' => fc_option('fc_home_hero_cta'),
    'cta_url'   => $fc_archive,
    'image'     => 'hero-2.jpg',
    'image_key' => 'fc_hero_image',
]);
?>

<section class="home-cta">
    <div class="container home-cta__inner">
        <div class="home-cta__copy" data-reveal>
            <h2 class="h2 home-cta__title"><?php echo esc_html(fc_option('fc_home_cta_title')); ?></h2>
            <p class="home-cta__text"><?php echo esc_html(fc_option('fc_home_cta_text')); ?></p>
            <a class="btn" href="<?php echo esc_url(fc_option('fc_cta_url', '#kontak')); ?>"><?php echo esc_html(fc_option('fc_cta_label', 'Hubungi Kami')); ?></a>
        </div>

        <ul class="stats" data-reveal>
            <?php for ($fc_i = 1; $fc_i <= 3; $fc_i++) : ?>
                <li class="stats__item">
                    <span class="stats__value"><?php echo esc_html(fc_option("fc_stat_{$fc_i}_value")); ?></span>
                    <span class="stats__label"><?php echo esc_html(fc_option("fc_stat_{$fc_i}_label")); ?></span>
                </li>
            <?php endfor; ?>
        </ul>
    </div>
</section>

<?php if ($fc_latest->have_posts()) : ?>
    <section class="section section--latest" id="pelatihan-terbaru">
        <div class="container">
            <div class="section-head section-head--split" data-reveal>
                <h2 class="h2 section-head__title"><?php echo esc_html(fc_option('fc_home_latest_title')); ?></h2>
                <a class="section-head__link" href="<?php echo esc_url($fc_archive); ?>"><?php esc_html_e('Lihat semua pelatihan', 'fresh-consultant'); ?></a>
            </div>

            <div class="course-grid">
                <?php while ($fc_latest->have_posts()) : $fc_latest->the_post(); ?>
                    <?php get_template_part('template-parts/card-course', null, ['post_id' => get_the_ID()]); ?>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php wp_reset_postdata(); ?>

<?php get_footer(); ?>
