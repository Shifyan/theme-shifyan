<?php
/**
 * Custom post types and taxonomies.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

add_action('init', 'fc_register_content_types');

function fc_register_content_types(): void
{
    register_post_type('pelatihan', [
        'labels' => [
            'name'          => __('Pelatihan', 'fresh-consultant'),
            'singular_name' => __('Pelatihan', 'fresh-consultant'),
            'add_new_item'  => __('Tambah Pelatihan', 'fresh-consultant'),
            'edit_item'     => __('Edit Pelatihan', 'fresh-consultant'),
            'all_items'     => __('Semua Pelatihan', 'fresh-consultant'),
            'search_items'  => __('Cari Pelatihan', 'fresh-consultant'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'menu_position' => 20,
        'rewrite'      => ['slug' => 'pelatihan', 'with_front' => false],
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest' => true,
    ]);

    $taxonomies = [
        'kategori_pelatihan' => [
            'label'   => __('Kategori Pelatihan', 'fresh-consultant'),
            'rewrite' => 'kategori-pelatihan',
        ],
        'lokasi_pelatihan' => [
            'label'   => __('Lokasi', 'fresh-consultant'),
            'rewrite' => 'lokasi-pelatihan',
        ],
        'metode_pelatihan' => [
            'label'   => __('Metode', 'fresh-consultant'),
            'rewrite' => 'metode-pelatihan',
        ],
        'sertifikasi_pelatihan' => [
            'label'   => __('Sertifikasi', 'fresh-consultant'),
            'rewrite' => 'sertifikasi-pelatihan',
        ],
    ];

    foreach ($taxonomies as $name => $args) {
        register_taxonomy($name, ['pelatihan'], [
            'labels' => [
                'name'          => $args['label'],
                'singular_name' => $args['label'],
                'add_new_item'  => sprintf(__('Tambah %s', 'fresh-consultant'), $args['label']),
            ],
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => $args['rewrite'], 'with_front' => false],
            'show_in_rest'      => true,
        ]);
    }

    register_post_type('pendaftaran', [
        'labels' => [
            'name'          => __('Pendaftaran', 'fresh-consultant'),
            'singular_name' => __('Pendaftaran', 'fresh-consultant'),
            'all_items'     => __('Pendaftaran', 'fresh-consultant'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-email-alt',
        'menu_position'       => 21,
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'        => true,
        'supports'            => ['title'],
        'exclude_from_search' => true,
    ]);
}

add_filter('manage_pelatihan_posts_columns', function (array $columns): array {
    $inserted = [];
    foreach ($columns as $key => $label) {
        $inserted[$key] = $label;
        if ($key === 'title') {
            $inserted['pelatihan_tanggal'] = __('Tanggal', 'fresh-consultant');
        }
    }
    return $inserted;
});

add_action('manage_pelatihan_posts_custom_column', function (string $column, int $postId): void {
    if ($column === 'pelatihan_tanggal') {
        echo esc_html(fc_tanggal_range($postId) ?: '—');
    }
}, 10, 2);
