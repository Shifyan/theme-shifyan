<?php
/**
 * Search + filter bar. Expects $args['action'] and optional $args['filters'].
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_action = $args['action'] ?? (get_post_type_archive_link('pelatihan') ?: home_url('/'));
$fc_filters = $args['filters'] ?? [];
$fc_chips = [
    'kategori_pelatihan'    => __('Kategori', 'fresh-consultant'),
    'metode_pelatihan'      => __('Metode', 'fresh-consultant'),
    'sertifikasi_pelatihan' => __('Sertifikasi', 'fresh-consultant'),
    'lokasi_pelatihan'      => __('Lokasi', 'fresh-consultant'),
];
?>
<section class="search-section">
    <div class="container">
        <form class="course-filter" role="search" method="get" action="<?php echo esc_url($fc_action); ?>" data-filter-form>
            <div class="search-bar">
                <div class="search-bar__field">
                    <?php echo fc_icon_img('search-interface-symbol.png', 'search-bar__icon'); ?>
                    <label class="visually-hidden" for="course-search"><?php esc_html_e('Cari pelatihan', 'fresh-consultant'); ?></label>
                    <input class="search-bar__input" id="course-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(fc_option('fc_search_placeholder')); ?>">
                    <input type="hidden" name="post_type" value="pelatihan">
                </div>
                <button class="btn search-bar__submit" type="submit"><?php echo esc_html(fc_option('fc_search_button')); ?></button>
            </div>

            <div class="filter-bar">
                <?php foreach ($fc_chips as $fc_taxonomy => $fc_label) : ?>
                    <?php echo fc_filter_dropdown($fc_taxonomy, $fc_label, fc_filter_terms($fc_taxonomy), (string) ($fc_filters[$fc_taxonomy] ?? '')); ?>
                <?php endforeach; ?>

                <?php
                echo fc_filter_dropdown(
                    'orderby',
                    __('Urutkan', 'fresh-consultant'),
                    ['terbaru' => __('Terbaru', 'fresh-consultant')],
                    (string) ($fc_filters['orderby'] ?? '')
                );
                ?>
            </div>
        </form>
    </div>
</section>
