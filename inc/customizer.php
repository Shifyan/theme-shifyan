<?php
/**
 * Customizer: brand content, hero, footer, contact.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

add_action('customize_register', function (WP_Customize_Manager $wp_customize): void {
    $wp_customize->get_setting('blogname')->transport = 'refresh';

    $wp_customize->add_panel('fc_panel', [
        'title'    => __('Pengaturan Fresh Consultant', 'fresh-consultant'),
        'priority' => 20,
    ]);

    $wp_customize->add_section('fc_hero', [
        'title' => __('Beranda', 'fresh-consultant'),
        'panel' => 'fc_panel',
    ]);

    $wp_customize->add_section('fc_archive', [
        'title'       => __('Halaman Pelatihan', 'fresh-consultant'),
        'panel'       => 'fc_panel',
        'description' => __('Teks hero di halaman daftar pelatihan.', 'fresh-consultant'),
    ]);

    $wp_customize->add_setting('fc_archive_hero_eyebrow', [
        'default'           => 'Program Pelatihan',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('fc_archive_hero_eyebrow', [
        'label'   => __('Eyebrow hero', 'fresh-consultant'),
        'section' => 'fc_archive',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('fc_archive_hero_title', [
        'default'           => "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional",
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('fc_archive_hero_title', [
        'label'   => __('Headline hero', 'fresh-consultant'),
        'section' => 'fc_archive',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting('fc_archive_hero_image', ['default' => 0, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'fc_archive_hero_image', [
        'label'     => __('Gambar hero halaman pelatihan', 'fresh-consultant'),
        'section'   => 'fc_archive',
        'mime_type' => 'image',
    ]));

    $text_fields = [
        'fc_hero_eyebrow' => ['Eyebrow', 'Fresh Consultant'],
        'fc_hero_title'   => ['Headline', "Solusi terbaik di setiap\nkebutuhan training Anda"],
        'fc_home_hero_text' => ['Teks hero beranda', 'Konsultasi, pelatihan, dan sertifikasi kompetensi untuk tim Anda — dirancang sesuai kebutuhan industri.'],
        'fc_home_hero_cta' => ['Label tombol hero', 'Lihat Pelatihan'],
        'fc_home_cta_title' => ['Judul section CTA', 'Siap Meningkatkan Kompetensi Tim Anda?'],
        'fc_home_cta_text' => ['Teks section CTA', 'Ceritakan kebutuhan training perusahaan Anda. Tim kami akan menyusun program yang tepat, dari perencanaan sampai sertifikasi.'],
        'fc_home_latest_title' => ['Judul section pelatihan terbaru', 'Pelatihan Terbaru'],
        'fc_stat_1_value' => ['Statistik 1 — angka', '100+'],
        'fc_stat_1_label' => ['Statistik 1 — label', 'Instruktur Profesional'],
        'fc_stat_2_value' => ['Statistik 2 — angka', '1000+'],
        'fc_stat_2_label' => ['Statistik 2 — label', 'Pelatihan'],
        'fc_stat_3_value' => ['Statistik 3 — angka', '1000+'],
        'fc_stat_3_label' => ['Statistik 3 — label', 'Partner'],
        'fc_search_placeholder' => ['Placeholder pencarian', 'Cari pelatihan atau kompetensi...'],
        'fc_search_button' => ['Label tombol cari', 'Cari Pelatihan'],
        'fc_sertifikasi_title' => ['Judul section sertifikasi', 'Sertifikasi'],
        'fc_non_sertifikasi_title' => ['Judul section non sertifikasi', 'Non Sertifikasi'],
        'fc_default_catatan' => ['Catatan sertifikat default', 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)'],
        'fc_cta_label' => ['Label CTA header', 'Hubungi Kami'],
        'fc_cta_url' => ['URL CTA header', '#kontak'],
    ];

    foreach ($text_fields as $key => [$label, $default]) {
        $wp_customize->add_setting($key, [
            'default'           => $default,
            'sanitize_callback' => $key === 'fc_cta_url' ? 'esc_url_raw' : 'sanitize_text_field',
        ]);
        $wp_customize->add_control($key, [
            'label'   => $label,
            'section' => 'fc_hero',
            'type'    => in_array($key, ['fc_hero_title', 'fc_default_catatan'], true) ? 'textarea' : 'text',
        ]);
    }

    $image_fields = [
        'fc_hero_image'     => 'Gambar hero beranda',
        'fc_detail_image'   => 'Gambar halaman detail pelatihan',
        'fc_register_image' => 'Foto panel pendaftaran',
    ];

    foreach ($image_fields as $key => $label) {
        $wp_customize->add_setting($key, [
            'default'           => 0,
            'sanitize_callback' => 'absint',
        ]);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $key, [
            'label'     => $label,
            'section'   => 'fc_hero',
            'mime_type' => 'image',
        ]));
    }

    $wp_customize->add_section('fc_footer', [
        'title' => __('Footer', 'fresh-consultant'),
        'panel' => 'fc_panel',
    ]);

    $footer_text = [
        'fc_footer_company' => ['Nama perusahaan', 'PT FRESH GALANG MANDIRI'],
        'fc_footer_address' => ['Alamat', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162'],
        'fc_footer_phone'   => ['Nomor kontak', '(0274) 422-1986'],
        'fc_footer_email'   => ['Email', 'fresh_consultant@yahoo.com'],
        'fc_footer_help'    => ['Judul bantuan', 'Butuh bantuan?'],
        'fc_footer_registered' => ['Label terdaftar', 'Terdaftar di'],
        'fc_footer_certified'  => ['Label tersertifikasi', 'Tersertifikasi'],
        'fc_footer_copyright'  => ['Copyright', sprintf('Copyright %s. PT FRESH GALANG MANDIRI', wp_date('Y'))],
    ];

    foreach ($footer_text as $key => [$label, $default]) {
        $wp_customize->add_setting($key, [
            'default'           => $default,
            'sanitize_callback' => in_array($key, ['fc_footer_address'], true) ? 'sanitize_textarea_field' : 'sanitize_text_field',
        ]);
        $wp_customize->add_control($key, [
            'label'   => $label,
            'section' => 'fc_footer',
            'type'    => $key === 'fc_footer_address' ? 'textarea' : 'text',
        ]);
    }

    $social = [
        'facebook'  => 'Facebook',
        'instagram' => 'Instagram',
        'linkedin'  => 'LinkedIn',
        'youtube'   => 'YouTube',
        'tiktok'    => 'TikTok',
    ];

    foreach ($social as $key => $label) {
        $setting = "fc_social_{$key}";
        $wp_customize->add_setting($setting, [
            'default'           => fc_social_networks()[$key]['url'] ?? '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control($setting, [
            'label'       => sprintf(__('URL %s', 'fresh-consultant'), $label),
            'description' => __('Kosongkan untuk menyembunyikan ikon ini.', 'fresh-consultant'),
            'section'     => 'fc_footer',
            'type'        => 'url',
        ]);
    }

    $wp_customize->add_section('fc_badges', [
        'title'       => __('Badge Legalitas', 'fresh-consultant'),
        'panel'       => 'fc_panel',
        'description' => __('Unggah logo badge untuk footer.', 'fresh-consultant'),
    ]);

    foreach (['fc_badge_alpk3' => 'Badge ALPK3', 'fc_badge_iso_9001' => 'Badge ISO 9001', 'fc_badge_iso_45001' => 'Badge ISO 45001'] as $key => $label) {
        $wp_customize->add_setting($key, ['default' => 0, 'sanitize_callback' => 'absint']);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $key, [
            'label'     => $label,
            'section'   => 'fc_badges',
            'mime_type' => 'image',
        ]));
    }

    $wp_customize->add_setting('fc_footer_logo', ['default' => 0, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'fc_footer_logo', [
        'label'     => __('Logo footer (versi terang)', 'fresh-consultant'),
        'section'   => 'fc_badges',
        'mime_type' => 'image',
    ]));

    $wp_customize->add_setting('fc_header_logo', ['default' => 0, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'fc_header_logo', [
        'label'       => __('Logo header', 'fresh-consultant'),
        'description' => __('Kosongkan untuk memakai logo bawaan tema.', 'fresh-consultant'),
        'section'     => 'fc_badges',
        'mime_type'   => 'image',
    ]));
    $wp_customize->add_section('fc_contact', [
        'title'       => __('Kontak', 'fresh-consultant'),
        'panel'       => 'fc_panel',
        'description' => __('Dipakai form pendaftaran dan notifikasi email.', 'fresh-consultant'),
    ]);

    foreach ([
        'fc_contact_email' => ['Email tujuan pendaftaran', get_option('admin_email')],
        'fc_contact_whatsapp' => ['Nomor WhatsApp', ''],
    ] as $key => [$label, $default]) {
        $wp_customize->add_setting($key, [
            'default'           => $default,
            'sanitize_callback' => $key === 'fc_contact_email' ? 'sanitize_email' : 'sanitize_text_field',
        ]);
        $wp_customize->add_control($key, ['label' => $label, 'section' => 'fc_contact', 'type' => 'text']);
    }
});

add_action('customize_controls_enqueue_scripts', function (): void {
    // Nothing extra needed; the media controls are core.
});
