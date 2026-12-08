<?php
/**
 * Archive: all trainings, split into sertifikasi and non sertifikasi.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();

$fc_filters = [];
foreach (['kategori_pelatihan', 'lokasi_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan', 'orderby'] as $fc_key) {
    $value = get_query_var($fc_key);
    if (! $value && isset($_GET[$fc_key])) {
        $value = sanitize_title(wp_unslash($_GET[$fc_key]));
    }
    if ($value) {
        $fc_filters[$fc_key] = $value;
    }
}

if (get_search_query() !== '') {
    $fc_filters['s'] = get_search_query();
}

$fc_page = max(1, (int) get_query_var('halaman'), isset($_GET['halaman']) ? absint(wp_unslash($_GET['halaman'])) : 1);
$fc_chosen = $fc_filters['sertifikasi_pelatihan'] ?? '';

$fc_sections = [];
if ($fc_chosen !== 'non-sertifikasi') {
    $fc_sections['sertifikasi'] = [
        fc_pelatihan_page($fc_filters, $fc_page, 'sertifikasi'),
        fc_option('fc_sertifikasi_title'),
        '',
    ];
}
if ($fc_chosen !== 'sertifikasi') {
    $fc_sections['non-sertifikasi'] = [
        fc_pelatihan_page($fc_filters, $fc_page, 'non-sertifikasi'),
        fc_option('fc_non_sertifikasi_title'),
        ' section--band',
    ];
}

$fc_heading = get_search_query() !== ''
    ? sprintf(__('Hasil pencarian: %s', 'fresh-consultant'), get_search_query())
    : (wp_strip_all_tags(get_the_archive_title()) ?: __('Pelatihan', 'fresh-consultant'));

// "Sertifikasi: Non Sertifikasi" reads badly; the section title says enough.
if ($fc_chosen === 'sertifikasi') {
    $fc_heading = fc_option('fc_sertifikasi_title');
} elseif ($fc_chosen === 'non-sertifikasi') {
    $fc_heading = fc_option('fc_non_sertifikasi_title');
}

// The plain archive shows the design headline; filters and searches show what was asked for.
$fc_is_plain = ! is_tax() && ! is_search() && $fc_chosen === '';
?>

<?php
get_template_part('template-parts/hero', null, [
    'eyebrow'   => fc_option('fc_archive_hero_eyebrow'),
    'title'     => $fc_is_plain ? fc_option('fc_archive_hero_title') : $fc_heading,
    'image'     => 'hero.jpg',
    'image_key' => 'fc_archive_hero_image',
]);
?>

<?php get_template_part('template-parts/search-bar', null, ['filters' => $fc_filters]); ?>

<?php $fc_paginated = false; ?>
<?php foreach ($fc_sections as $fc_key => [$fc_query, $fc_title, $fc_modifier]) : ?>
    <section class="section<?php echo esc_attr($fc_modifier); ?>" id="<?php echo esc_attr($fc_key); ?>">
        <div class="container">
            <div class="section-head" data-reveal>
                <h2 class="h2 section-head__title"><?php echo esc_html($fc_title); ?></h2>
            </div>

            <?php if ($fc_query->have_posts()) : ?>
                <div class="course-grid">
                    <?php while ($fc_query->have_posts()) : $fc_query->the_post(); ?>
                        <?php get_template_part('template-parts/card-course', null, ['post_id' => get_the_ID()]); ?>
                    <?php endwhile; ?>
                </div>

                <?php // Both sections page on the same ?halaman: one control is enough. ?>
                <?php if (! $fc_paginated) : ?>
                    <?php echo fc_pagination($fc_query, 'halaman'); ?>
                    <?php $fc_paginated = true; ?>
                <?php endif; ?>
            <?php else : ?>
                <?php get_template_part('template-parts/empty-state', null, ['compact' => true]); ?>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php wp_reset_postdata(); ?>
<?php get_footer(); ?>
