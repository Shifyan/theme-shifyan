<?php
/**
 * One-time demo content so the theme renders before the editor fills it in.
 * Runs when the theme is activated and only creates what is missing.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

add_action('after_switch_theme', 'fc_seed_demo_content');

function fc_seed_demo_content(): void
{
    $terms = [
        'kategori_pelatihan' => ['K3 & Safety', 'Konstruksi', 'Manajemen'],
        'lokasi_pelatihan'   => ['Yogyakarta', 'Jakarta', 'Surabaya'],
        'metode_pelatihan'   => ['Online', 'Tatap Muka (Offline)', 'Blended'],
        'sertifikasi_pelatihan' => ['Sertifikasi', 'Non Sertifikasi'],
    ];

    $termIds = [];
    foreach ($terms as $taxonomy => $names) {
        foreach ($names as $name) {
            $existing = term_exists($name, $taxonomy);
            if (! $existing) {
                $existing = wp_insert_term($name, $taxonomy);
            }
            if (! is_wp_error($existing)) {
                $termIds[$name] = (int) ($existing['term_id'] ?? $existing);
            }
        }
    }

    $courses = [
        [
            'title' => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Yogyakarta',
            'metode' => 'Tatap Muka (Offline)',
            'sertifikasi' => 'Sertifikasi',
            'hari' => 21,
            'badge' => 'Offline',
        ],
        [
            'title' => 'Pelatihan Ahli K3 Umum',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Yogyakarta',
            'metode' => 'Online',
            'sertifikasi' => 'Sertifikasi',
            'hari' => 35,
            'badge' => 'Online',
        ],
        [
            'title' => 'Pelatihan Teknisi K3 Listrik',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Jakarta',
            'metode' => 'Online',
            'sertifikasi' => 'Sertifikasi',
            'hari' => 49,
            'badge' => 'Online',
        ],
        [
            'title' => 'Pelatihan Operator Scaffolding',
            'kategori' => 'Konstruksi',
            'lokasi' => 'Surabaya',
            'metode' => 'Tatap Muka (Offline)',
            'sertifikasi' => 'Sertifikasi',
            'hari' => 63,
            'badge' => 'Offline',
        ],
        [
            'title' => 'Pelatihan Ahli K3 Kimia',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Yogyakarta',
            'metode' => 'Blended',
            'sertifikasi' => 'Sertifikasi',
            'hari' => 77,
            'badge' => 'Blended',
        ],
        [
            'title' => 'Induksi Keselamatan Kerja untuk Pekerja Baru',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Yogyakarta',
            'metode' => 'Online',
            'sertifikasi' => 'Non Sertifikasi',
            'hari' => 14,
            'badge' => 'Online',
        ],
        [
            'title' => 'Pelatihan Penggunaan Alat Pelindung Diri',
            'kategori' => 'K3 & Safety',
            'lokasi' => 'Jakarta',
            'metode' => 'Tatap Muka (Offline)',
            'sertifikasi' => 'Non Sertifikasi',
            'hari' => 28,
            'badge' => 'Offline',
        ],
        [
            'title' => 'Pelatihan Tanggap Darurat dan Evakuasi',
            'kategori' => 'Manajemen',
            'lokasi' => 'Surabaya',
            'metode' => 'Blended',
            'sertifikasi' => 'Non Sertifikasi',
            'hari' => 42,
            'badge' => 'Blended',
        ],
        [
            'title' => 'Pelatihan Housekeeping 5S di Tempat Kerja',
            'kategori' => 'Manajemen',
            'lokasi' => 'Yogyakarta',
            'metode' => 'Online',
            'sertifikasi' => 'Non Sertifikasi',
            'hari' => 56,
            'badge' => 'Online',
        ],
        [
            'title' => 'Pelatihan Inspeksi Keselamatan Area Kerja',
            'kategori' => 'Konstruksi',
            'lokasi' => 'Jakarta',
            'metode' => 'Tatap Muka (Offline)',
            'sertifikasi' => 'Non Sertifikasi',
            'hari' => 70,
            'badge' => 'Offline',
        ],
    ];

    foreach ($courses as $course) {
        if (get_page_by_title_safe($course['title'])) {
            continue;
        }

        // Dates stay ahead of the clock, so demo trainings never look expired.
        $mulai = wp_date('Y-m-d', strtotime('+' . (int) $course['hari'] . ' days'));
        $selesai = wp_date('Y-m-d', strtotime('+' . (int) ($course['hari'] + 4) . ' days'));

        $postId = wp_insert_post([
            'post_type'   => 'pelatihan',
            'post_status' => 'publish',
            'post_title'  => $course['title'],
            'post_content' => "<p>Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi. Pelatihan ini membekali peserta dengan pengetahuan dan keterampilan bekerja di ketinggian secara aman, mulai dari identifikasi bahaya, pemilihan alat pelindung, sampai prosedur penyelamatan darurat.</p>\n<p>Materi disampaikan oleh instruktur bersertifikat dengan kombinasi presentasi, diskusi, studi kasus, dan praktik di lapangan.</p>",
            'post_excerpt' => 'Pelatihan kompetensi K3 dengan instruktur bersertifikat dan evaluasi akhir.',
            'meta_input'  => [
                'fc_badge'           => $course['badge'],
                'fc_tanggal_mulai'   => $mulai,
                'fc_tanggal_selesai' => $selesai,
                'fc_modul'           => "Kelompok Dasar | Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP); Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1 JP); Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1 JP); Prinsip Pencegahan Faktor Jatuh (1 JP)\nKelompok Penunjang | Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2 JP)",
                'fc_persyaratan'     => "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelamin baik (sehat jasmani dan rohani)\nBekerja penuh di instansi yang bersangkutan",
                'fc_fasilitas'       => "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir",
                'fc_metode_belajar'  => "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation",
                'fc_jadwal'          => sprintf("%s | - | %s", fc_format_date($mulai), $course['lokasi']),
            ],
        ]);

        if (is_wp_error($postId)) {
            continue;
        }

        foreach (['kategori_pelatihan' => 'kategori', 'lokasi_pelatihan' => 'lokasi', 'metode_pelatihan' => 'metode', 'sertifikasi_pelatihan' => 'sertifikasi'] as $taxonomy => $key) {
            if (! empty($termIds[$course[$key]])) {
                wp_set_object_terms($postId, [$termIds[$course[$key]]], $taxonomy);
            }
        }
    }

    if (! get_option('page_on_front')) {
        $front = get_page_by_path('beranda');
        if (! $front) {
            $frontId = wp_insert_post([
                'post_type'   => 'page',
                'post_status' => 'publish',
                'post_title'  => __('Beranda', 'fresh-consultant'),
                'post_name'   => 'beranda',
            ]);
            if (! is_wp_error($frontId)) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $frontId);
            }
        }
    }

    $registration = get_page_by_path('pendaftaran');
    if (! $registration) {
        $registrationId = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => __('Pendaftaran Pelatihan', 'fresh-consultant'),
            'post_name'    => 'pendaftaran',
            'post_content' => '',
        ]);
        if (! is_wp_error($registrationId)) {
            update_post_meta($registrationId, '_wp_page_template', 'template-pendaftaran.php');
            update_post_meta($registrationId, '_fc_pendaftaran', '1');
        }
    }

    if (! has_nav_menu('primary')) {
        $menuId = wp_create_menu_if_missing();
    }

    fc_attach_demo_thumbnails();

    flush_rewrite_rules();
}

/**
 * Give seeded trainings a featured image so cards look like the design.
 */
function fc_attach_demo_thumbnails(): void
{
    $source = get_template_directory() . '/assets/img/thumb.jpg';
    if (! file_exists($source)) {
        return;
    }

    $existing = get_posts([
        'post_type'      => 'attachment',
        'post_mime_type' => 'image',
        'numberposts'    => 1,
        'meta_key'       => '_fc_demo_thumb',
        'fields'         => 'ids',
    ]);

    $attachmentId = $existing[0] ?? 0;

    if (! $attachmentId) {
        $upload = wp_upload_bits('pelatihan-default.jpg', null, (string) file_get_contents($source));
        if (! empty($upload['error'])) {
            return;
        }

        $attachmentId = wp_insert_attachment([
            'post_mime_type' => 'image/jpeg',
            'post_title'     => __('Thumbnail pelatihan', 'fresh-consultant'),
            'post_status'    => 'inherit',
        ], $upload['file']);

        if (! is_wp_error($attachmentId)) {
            require_once ABSPATH . 'wp-admin/includes/image.php';
            wp_update_attachment_metadata($attachmentId, wp_generate_attachment_metadata($attachmentId, $upload['file']));
            update_post_meta($attachmentId, '_fc_demo_thumb', '1');
        }
    }

    if (! $attachmentId || is_wp_error($attachmentId)) {
        return;
    }

    $trainings = get_posts(['post_type' => 'pelatihan', 'numberposts' => -1, 'fields' => 'ids']);

    foreach ($trainings as $trainingId) {
        if (! has_post_thumbnail($trainingId)) {
            set_post_thumbnail($trainingId, $attachmentId);
        }
    }
}

/**
 * Local helper: title lookup without deprecated core function.
 */
function get_page_by_title_safe(string $title): ?WP_Post
{
    $query = new WP_Query([
        'post_type'              => 'pelatihan',
        'title'                  => $title,
        'posts_per_page'         => 1,
        'post_status'            => 'any',
        'no_found_rows'          => true,
        'update_post_term_cache' => false,
    ]);

    return $query->posts[0] ?? null;
}

function wp_create_menu_if_missing(): int
{
    $menuName = __('Navigasi Utama', 'fresh-consultant');
    $menu = wp_get_nav_menu_object($menuName);

    if (! $menu) {
        $menuId = wp_create_nav_menu($menuName);
        if (is_wp_error($menuId)) {
            return 0;
        }
    } else {
        $menuId = (int) $menu->term_id;
    }

    $items = [
        ['title' => __('Beranda', 'fresh-consultant'), 'url' => home_url('/')],
        ['title' => __('Pelatihan', 'fresh-consultant'), 'type' => 'post_type_archive', 'object' => 'pelatihan'],
        ['title' => __('Pendaftaran', 'fresh-consultant'), 'url' => fc_page_url('pendaftaran')],
    ];

    foreach ($items as $item) {
        wp_update_nav_menu_item($menuId, 0, [
            'menu-item-title'      => $item['title'],
            'menu-item-url'        => $item['url'] ?? '',
            'menu-item-type'       => $item['type'] ?? 'custom',
            'menu-item-object'     => $item['object'] ?? '',
            'menu-item-status'     => 'publish',
        ]);
    }

    set_theme_mod('nav_menu_locations', array_merge(
        (array) get_theme_mod('nav_menu_locations', []),
        ['primary' => $menuId, 'footer' => $menuId]
    ));

    return $menuId;
}
