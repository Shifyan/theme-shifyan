<?php
/**
 * Template helpers and data accessors.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

function fc_asset(string $path): string
{
    return get_template_directory_uri() . '/assets/' . ltrim($path, '/');
}

/**
 * Bitmap icon from assets/img. Empty alt keeps it decorative for screen readers.
 */
function fc_icon_img(string $file, string $class = '', string $alt = ''): string
{
    return sprintf(
        '<img class="%s" src="%s" alt="%s"%s width="16" height="16" decoding="async">',
        esc_attr($class),
        esc_url(fc_asset('img/' . $file)),
        esc_attr($alt),
        $alt === '' ? ' aria-hidden="true"' : ''
    );
}

function fc_chevron(string $class = 'chevron'): string
{
    return fc_icon_img('down.png', $class);
}

/**
 * Social networks: asset icon + mock home URL, all overridable in the Customizer.
 */
function fc_social_networks(): array
{
    return [
        'facebook'  => ['label' => 'Facebook', 'icon' => 'facebook-app-symbol.png', 'url' => 'https://www.facebook.com/'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'social-media.png', 'url' => 'https://www.instagram.com/'],
        'linkedin'  => ['label' => 'LinkedIn', 'icon' => 'linkedin.png', 'url' => 'https://www.linkedin.com/'],
        'youtube'   => ['label' => 'YouTube', 'icon' => 'youtube.png', 'url' => 'https://www.youtube.com/'],
        'tiktok'    => ['label' => 'TikTok', 'icon' => 'tik-tok.png', 'url' => 'https://www.tiktok.com/'],
    ];
}

/**
 * Permalink of a page by slug, independent of the permalink setting.
 */
function fc_page_url(string $slug): string
{
    $page = get_page_by_path($slug);

    return $page ? (string) get_permalink($page) : home_url('/' . trim($slug, '/') . '/');
}

/**
 * Option defaults, all editable from the Customizer.
 */
function fc_defaults(): array
{
    return [
        'fc_hero_eyebrow'          => 'Fresh Consultant',
        'fc_hero_title'            => "Solusi terbaik di setiap\nkebutuhan training Anda",
        'fc_home_hero_text'        => 'Konsultasi, pelatihan, dan sertifikasi kompetensi untuk tim Anda — dirancang sesuai kebutuhan industri.',
        'fc_home_hero_cta'         => 'Lihat Pelatihan',
        'fc_home_cta_title'        => 'Siap Meningkatkan Kompetensi Tim Anda?',
        'fc_home_cta_text'         => 'Ceritakan kebutuhan training perusahaan Anda. Tim kami akan menyusun program yang tepat, dari perencanaan sampai sertifikasi.',
        'fc_home_latest_title'     => 'Pelatihan Terbaru',
        'fc_archive_hero_eyebrow'  => 'Program Pelatihan',
        'fc_archive_hero_title'    => "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional",
        'fc_stat_1_value'          => '100+',
        'fc_stat_1_label'          => 'Instruktur Profesional',
        'fc_stat_2_value'          => '1000+',
        'fc_stat_2_label'          => 'Pelatihan',
        'fc_stat_3_value'          => '1000+',
        'fc_stat_3_label'          => 'Partner',
        'fc_search_placeholder'    => 'Cari pelatihan atau kompetensi...',
        'fc_search_button'         => 'Cari Pelatihan',
        'fc_sertifikasi_title'     => 'Sertifikasi',
        'fc_non_sertifikasi_title' => 'Non Sertifikasi',
        'fc_default_catatan'       => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
        'fc_cta_label'             => 'Hubungi Kami',
        'fc_cta_url'               => '#kontak',
        'fc_footer_company'        => 'PT FRESH GALANG MANDIRI',
        'fc_footer_address'        => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
        'fc_footer_phone'          => '(0274) 422-1986',
        'fc_footer_email'          => 'fresh_consultant@yahoo.com',
        'fc_footer_help'           => 'Butuh bantuan?',
        'fc_footer_copyright'      => 'Copyright ' . wp_date('Y') . '. PT FRESH GALANG MANDIRI',
        'fc_social_facebook'       => 'https://www.facebook.com/',
        'fc_social_instagram'      => 'https://www.instagram.com/',
        'fc_social_linkedin'       => 'https://www.linkedin.com/',
        'fc_social_youtube'        => 'https://www.youtube.com/',
        'fc_social_tiktok'         => 'https://www.tiktok.com/',
    ];
}

/**
 * Theme option with default, all editable from the Customizer.
 */
function fc_option(string $key, string $default = ''): string
{
    $fallback = $default !== '' ? $default : (fc_defaults()[$key] ?? '');
    $value = get_theme_mod($key, $fallback);

    return is_string($value) && $value !== '' ? $value : $fallback;
}

function fc_option_image(string $key, string $fallback): string
{
    $id = (int) get_theme_mod($key, 0);

    if ($id > 0) {
        $url = wp_get_attachment_image_url($id, 'full');
        if ($url) {
            return $url;
        }
    }

    return fc_asset('img/' . $fallback);
}

function fc_parse_lines(string $value): array
{
    $lines = preg_split('/\r\n|\r|\n/', $value);

    return array_values(array_filter(array_map('trim', (array) $lines), static fn ($line) => $line !== ''));
}

function fc_parse_modul(string $value): array
{
    $groups = [];

    foreach (fc_parse_lines($value) as $line) {
        [$title, $items] = array_pad(explode('|', $line, 2), 2, '');
        $points = array_values(array_filter(array_map('trim', explode(';', $items))));

        if (trim($title) === '' && $points === []) {
            continue;
        }

        $groups[] = ['title' => trim($title), 'items' => $points];
    }

    return $groups;
}

function fc_pelatihan_meta(int $postId, string $key): string
{
    $value = get_post_meta($postId, $key, true);

    return is_string($value) ? $value : '';
}

function fc_format_date(string $date): string
{
    $timestamp = strtotime($date);

    if (! $timestamp) {
        return '';
    }

    return wp_date('j F Y', $timestamp);
}

function fc_tanggal_range(int $postId): string
{
    $start = fc_pelatihan_meta($postId, 'fc_tanggal_mulai');
    $end = fc_pelatihan_meta($postId, 'fc_tanggal_selesai');

    if ($start === '') {
        return '';
    }

    if ($end === '' || $end === $start) {
        return fc_format_date($start);
    }

    $startTs = strtotime($start);
    $endTs = strtotime($startTs ? $end : $start);

    if (! $startTs || ! $endTs) {
        return fc_format_date($start);
    }

    if (wp_date('Y-m', $startTs) === wp_date('Y-m', $endTs)) {
        return wp_date('j', $startTs) . ' – ' . wp_date('j F Y', $endTs);
    }

    return wp_date('j M', $startTs) . ' – ' . wp_date('j M Y', $endTs);
}

/**
 * A training is closed once its last day has passed.
 */
function fc_pelatihan_expired(int $postId): bool
{
    $end = fc_pelatihan_meta($postId, 'fc_tanggal_selesai') ?: fc_pelatihan_meta($postId, 'fc_tanggal_mulai');

    if ($end === '') {
        return false;
    }

    $timestamp = strtotime($end . ' 23:59:59');

    return $timestamp !== false && $timestamp < current_time('timestamp');
}

/**
 * First term name of a taxonomy for a post, or ''.
 */
function fc_term_name(int $postId, string $taxonomy): string
{
    $terms = get_the_terms($postId, $taxonomy);

    if (is_wp_error($terms) || empty($terms)) {
        return '';
    }

    return $terms[0]->name;
}

function fc_pelatihan_meta_line(int $postId): string
{
    return implode(' | ', array_filter([
        fc_term_name($postId, 'kategori_pelatihan'),
        fc_term_name($postId, 'lokasi_pelatihan'),
    ]));
}

function fc_pelatihan_method(int $postId): string
{
    $badge = fc_pelatihan_meta($postId, 'fc_badge');

    return $badge !== '' ? $badge : (fc_term_name($postId, 'metode_pelatihan') ?: __('Online', 'fresh-consultant'));
}

function fc_pelatihan_catatan(int $postId): string
{
    $value = fc_pelatihan_meta($postId, 'fc_catatan');

    return $value !== '' ? $value : fc_option('fc_default_catatan', 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)');
}

function fc_pelatihan_thumbnail_url(int $postId, string $size = 'fc-card'): string
{
    $url = get_the_post_thumbnail_url($postId, $size);

    return $url ?: fc_asset('img/thumb.jpg');
}

function fc_pelatihan_url(int $postId): string
{
    return (string) get_permalink($postId);
}

/**
 * Pagination markup matching the design. The secondary listings pass their own
 * param: a "paged" beyond the main query's range makes WordPress 404.
 */
function fc_pagination(WP_Query $query, string $param = 'paged'): string
{
    $total = (int) $query->max_num_pages;

    if ($total < 2) {
        return '';
    }

    $current = (int) get_query_var($param);
    if ($current < 1 && isset($_GET[$param])) {
        $current = absint(wp_unslash($_GET[$param]));
    }
    // An out-of-range page renders the last one (see fc_pelatihan_page).
    $current = min($total, max(1, $current));
    $links = paginate_links([
        'base'      => add_query_arg($param, '%#%', remove_query_arg($param)),
        'format'    => '',
        'total'     => $total,
        'current'   => $current,
        'type'      => 'array',
        'mid_size'  => 2,
        'end_size'  => 1,
        'prev_text' => '<span aria-hidden="true">‹</span>',
        'next_text' => '<span aria-hidden="true">›</span>',
    ]);

    if (empty($links)) {
        return '';
    }

    $items = '';
    foreach ($links as $link) {
        $items .= str_replace(
            ['page-numbers current', 'page-numbers'],
            ['pagination__item is-current', 'pagination__item'],
            $link
        );
    }

    return sprintf(
        '<nav class="pagination" aria-label="%s">%s</nav>',
        esc_attr__('Navigasi halaman', 'fresh-consultant'),
        $items
    );
}

/**
 * Nav fallback so the header still works before a menu is assigned.
 */
function fc_menu_fallback(): void
{
    $items = [
        [__('Beranda', 'fresh-consultant'), home_url('/')],
        [__('Pelatihan', 'fresh-consultant'), get_post_type_archive_link('pelatihan')],
        [__('Pendaftaran', 'fresh-consultant'), fc_page_url('pendaftaran')],
    ];

    echo '<ul class="nav__list">';
    foreach ($items as [$label, $url]) {
        printf('<li class="nav__item"><a class="nav__link" href="%s">%s</a></li>', esc_url($url), esc_html($label));
    }
    echo '</ul>';
}

/**
 * Icon sprite as inline SVG paths (stroke icons from the design).
 */
function fc_icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'chevron-right' => '<path d="m2.5 2 4 4.5-4 4.5"/>',
        'calendar'  => '<rect x="2" y="3.25" width="12" height="11" rx="1.75"/><path d="M2 6.5h12M5.5 1.5v3M10.5 1.5v3"/>',
        'check'     => '<path d="m2 7 3.5 3.5L12 3"/>',
        'phone'     => '<path d="M4.2 2h2l1 2.6-1.4 1.2a9.5 9.5 0 0 0 4.4 4.4l1.2-1.4L14 9.8v2a1.8 1.8 0 0 1-2 1.9A11.4 11.4 0 0 1 2.3 4a1.8 1.8 0 0 1 1.9-2Z"/>',
        'mail'      => '<rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.6"/><path d="m2.5 4.5 5.5 4 5.5-4"/>',
        'pin'       => '<path d="M8 14s4.5-4.1 4.5-7.25a4.5 4.5 0 1 0-9 0C3.5 9.9 8 14 8 14Z"/><circle cx="8" cy="6.75" r="1.75"/>',
        'presentation' => '<path d="M1.5 5.5h13M3 5.5v6.25h10V5.5M8 11.75V14M5.5 14h5"/><path d="M8 1.5v2.75"/>',
        'close'     => '<path d="m3 3 10 10M13 3 3 13"/>',
    ];

    if (! isset($paths[$name])) {
        return '';
    }

    return sprintf(
        '<svg class="%s" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        esc_attr($class),
        $paths[$name]
    );
}

/**
 * Query pelatihan for a section, with optional taxonomy filters.
 */
function fc_pelatihan_query(array $filters = [], int $perPage = 12, int $page = 1): WP_Query
{
    $args = [
        'post_type'      => 'pelatihan',
        'posts_per_page' => $perPage,
        'paged'          => $page,
        'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ];

    $taxQuery = [];
    foreach (['kategori_pelatihan', 'lokasi_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan'] as $taxonomy) {
        $value = isset($filters[$taxonomy]) ? sanitize_title((string) $filters[$taxonomy]) : '';
        if ($value !== '') {
            $taxQuery[] = ['taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => $value];
        }
    }

    if ($taxQuery !== []) {
        $args['tax_query'] = $taxQuery;
    }

    if (! empty($filters['s'])) {
        $args['s'] = sanitize_text_field((string) $filters['s']);
    }

    if (($filters['orderby'] ?? '') === 'terbaru') {
        $args['orderby'] = 'date';
    }

    return new WP_Query($args);
}

/**
 * Query one sertifikasi section, clamped to its last page so an out-of-range
 * ?halaman never renders an empty listing.
 */
function fc_pelatihan_page(array $filters, int $page, string $sertifikasi): WP_Query
{
    $page = max(1, $page);
    $query = fc_pelatihan_query(array_merge($filters, ['sertifikasi_pelatihan' => $sertifikasi]), 12, $page);

    if (! $query->have_posts() && $page > 1) {
        $query = fc_pelatihan_query(array_merge($filters, ['sertifikasi_pelatihan' => $sertifikasi]), 12, max(1, (int) $query->max_num_pages));
    }

    return $query;
}

/**
 * Trainings offered in the registration select: post ID => title.
 */
function fc_pelatihan_options(): array
{
    $options = [];

    foreach (fc_pelatihan_query([], -1)->posts as $training) {
        $options[$training->ID] = $training->post_title;
    }

    return $options;
}

/**
 * Offer options for a filter chip, straight from taxonomy terms.
 */
function fc_filter_terms(string $taxonomy): array
{
    $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => true]);
    $options = [];

    foreach (is_wp_error($terms) ? [] : $terms as $term) {
        $options[$term->slug] = $term->name;
    }

    return $options;
}

/**
 * Filter chip as a native <details> dropdown: no JS needed to open or pick.
 */
function fc_filter_dropdown(string $name, string $label, array $options, string $selected = ''): string
{
    if ($options === []) {
        return '';
    }

    $isChosen = $selected !== '' && isset($options[$selected]);
    $current = $isChosen ? $label . ': ' . $options[$selected] : $label;
    $items = sprintf(
        '<label class="dropdown__option"><input class="dropdown__radio" type="radio" name="%s" value=""%s><span>%s</span></label>',
        esc_attr($name),
        checked($selected, '', false),
        esc_html($label)
    );

    foreach ($options as $slug => $optionLabel) {
        $items .= sprintf(
            '<label class="dropdown__option"><input class="dropdown__radio" type="radio" name="%s" value="%s"%s><span>%s</span></label>',
            esc_attr($name),
            esc_attr($slug),
            checked($selected, (string) $slug, false),
            esc_html($optionLabel)
        );
    }

    return sprintf(
        '<details class="dropdown"%s data-dropdown><summary class="dropdown__trigger"><span class="dropdown__label" data-label="%s">%s</span>%s</summary><div class="dropdown__panel">%s</div></details>',
        $isChosen ? ' data-chosen' : '',
        esc_attr($label),
        esc_html($current),
        fc_chevron('dropdown__chevron'),
        $items
    );
}
