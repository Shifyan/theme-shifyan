<?php
/**
 * Training meta fields.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

const FC_PELATIHAN_META = [
    'fc_badge'         => ['label' => 'Badge metode', 'help' => 'Teks badge di atas thumbnail. Kosongkan untuk memakai nama metode pertama.'],
    'fc_tanggal_mulai' => ['label' => 'Tanggal mulai', 'type' => 'date'],
    'fc_tanggal_selesai' => ['label' => 'Tanggal selesai', 'type' => 'date'],
    'fc_catatan'       => ['label' => 'Catatan sertifikat', 'help' => 'Ditampilkan sebagai badge biru di bawah judul halaman detail.'],
    'fc_modul'         => ['label' => 'Modul', 'type' => 'textarea', 'rows' => 6, 'help' => 'Satu kelompok per baris: Nama Kelompok | Item satu; Item dua'],
    'fc_persyaratan'   => ['label' => 'Persyaratan peserta', 'type' => 'textarea', 'rows' => 4, 'help' => 'Satu item per baris.'],
    'fc_fasilitas'     => ['label' => 'Fasilitas', 'type' => 'textarea', 'rows' => 4, 'help' => 'Satu item per baris.'],
    'fc_metode_belajar' => ['label' => 'Metode training', 'type' => 'textarea', 'rows' => 4, 'help' => 'Satu item per baris.'],
    'fc_jadwal'        => ['label' => 'Jadwal', 'type' => 'textarea', 'rows' => 4, 'help' => 'Satu jadwal per baris: Tanggal | Tempat | Kota'],
];

add_action('add_meta_boxes', function (): void {
    add_meta_box('fc-pelatihan-detail', __('Detail Pelatihan', 'fresh-consultant'), 'fc_render_pelatihan_meta_box', 'pelatihan', 'normal', 'high');
});

function fc_render_pelatihan_meta_box(WP_Post $post): void
{
    wp_nonce_field('fc_save_pelatihan', 'fc_pelatihan_nonce');

    echo '<div style="display:grid;gap:16px">';
    foreach (FC_PELATIHAN_META as $key => $field) {
        $value = (string) get_post_meta($post->ID, $key, true);
        $id = esc_attr($key);
        printf('<p style="margin:0"><label for="%1$s" style="display:block;font-weight:600;margin-bottom:4px">%2$s</label>', $id, esc_html($field['label']));

        if (($field['type'] ?? '') === 'textarea') {
            printf(
                '<textarea id="%1$s" name="%1$s" rows="%3$d" class="widefat" style="font-family:monospace">%2$s</textarea>',
                $id,
                esc_textarea($value),
                (int) ($field['rows'] ?? 4)
            );
        } elseif (($field['type'] ?? '') === 'date') {
            printf('<input type="date" id="%1$s" name="%1$s" value="%2$s" class="widefat">', $id, esc_attr($value));
        } else {
            printf('<input type="text" id="%1$s" name="%1$s" value="%2$s" class="widefat">', $id, esc_attr($value));
        }

        if (! empty($field['help'])) {
            printf('<span style="display:block;color:#646970;margin-top:4px">%s</span>', esc_html($field['help']));
        }
        echo '</p>';
    }
    echo '</div>';
}

add_action('save_post_pelatihan', function (int $postId, WP_Post $post): void {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! current_user_can('edit_post', $postId)) {
        return;
    }
    if (! isset($_POST['fc_pelatihan_nonce']) || ! wp_verify_nonce(sanitize_key(wp_unslash($_POST['fc_pelatihan_nonce'])), 'fc_save_pelatihan')) {
        return;
    }

    foreach (array_keys(FC_PELATIHAN_META) as $key) {
        $raw = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
        $value = (FC_PELATIHAN_META[$key]['type'] ?? '') === 'textarea'
            ? sanitize_textarea_field($raw)
            : sanitize_text_field($raw);

        if ($value === '') {
            delete_post_meta($postId, $key);
        } else {
            update_post_meta($postId, $key, $value);
        }
    }
}, 10, 2);

add_action('add_meta_boxes', function (): void {
    add_meta_box('fc-pendaftaran-detail', __('Data Pendaftar', 'fresh-consultant'), function (WP_Post $post): void {
        $rows = [
            'nama'       => 'Nama',
            'perusahaan' => 'Perusahaan',
            'email'      => 'Email',
            'telepon'    => 'No HP',
            'pelatihan'  => 'Pelatihan',
            'peserta'    => 'Jumlah peserta',
            'pesan'      => 'Pesan',
            'sumber'     => 'Sumber form',
        ];

        echo '<table class="widefat striped">';
        foreach ($rows as $key => $label) {
            printf('<tr><th style="width:160px">%s</th><td>%s</td></tr>', esc_html($label), nl2br(esc_html((string) get_post_meta($post->ID, '_fc_' . $key, true))));
        }
        echo '</table>';
    }, 'pendaftaran', 'normal', 'high');
}, 10, 0);
