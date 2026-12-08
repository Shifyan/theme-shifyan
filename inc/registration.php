<?php
/**
 * Training registration form handling.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

const FC_REGISTRATION_ACTION = 'fc_submit_pendaftaran';

function fc_registration_fields(): array
{
    return [
        'step1' => [
            'pelatihan_id' => ['label' => 'Judul Pelatihan', 'required' => true, 'type' => 'combo'],
            'peserta'    => ['label' => 'Jumlah Peserta', 'required' => false, 'placeholder' => 'Contoh : 10 Peserta'],
            'perusahaan' => ['label' => 'Nama Perusahaan', 'required' => true, 'placeholder' => 'Masukan nama perusahaan'],
        ],
        'step2' => [
            'nama'    => ['label' => 'Nama Lengkap', 'required' => true, 'placeholder' => 'Masukkan nama lengkap Anda'],
            'email'   => ['label' => 'Email', 'required' => true, 'placeholder' => 'Masukkan email Anda', 'type' => 'email'],
            'telepon' => ['label' => 'No HP', 'required' => true, 'placeholder' => 'Contoh: 0812 3456 7890', 'type' => 'tel'],
        ],
        'step3' => [
            'pesan' => ['label' => 'Pesan', 'required' => false, 'placeholder' => 'Tulis pesan Anda', 'type' => 'textarea'],
        ],
    ];
}

function fc_registration_steps(): array
{
    return [
        'step1' => __('Informasi Pelatihan', 'fresh-consultant'),
        'step2' => __('Informasi Kontak', 'fresh-consultant'),
        'step3' => __('Konfirmasi', 'fresh-consultant'),
    ];
}

/**
 * Digits-only phone of 8–15 characters, optionally with +, spaces, dashes or brackets.
 */
function fc_is_valid_phone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone);

    return preg_match('/^[0-9+()\s.-]+$/', $phone) === 1
        && strlen((string) $digits) >= 8
        && strlen((string) $digits) <= 15;
}

add_action('admin_post_' . FC_REGISTRATION_ACTION, 'fc_handle_registration');
add_action('admin_post_nopriv_' . FC_REGISTRATION_ACTION, 'fc_handle_registration');

function fc_handle_registration(): void
{
    $redirect = wp_get_referer() ?: fc_page_url('pendaftaran');

    if (! isset($_POST['fc_registration_nonce']) || ! wp_verify_nonce(sanitize_key(wp_unslash($_POST['fc_registration_nonce'])), FC_REGISTRATION_ACTION)) {
        wp_safe_redirect(add_query_arg('pendaftaran', 'invalid', $redirect));
        exit;
    }

    $data = [];
    foreach (fc_registration_fields() as $fields) {
        foreach ($fields as $key => $field) {
            $raw = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
            $data[$key] = match ($field['type'] ?? 'text') {
                'select'   => absint($raw),
                'textarea' => sanitize_textarea_field($raw),
                default    => sanitize_text_field($raw),
            };
        }
    }

    if (! empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('pendaftaran', 'invalid', $redirect));
        exit;
    }

    foreach (fc_registration_fields() as $fields) {
        foreach ($fields as $key => $field) {
            if (! empty($field['required']) && empty($data[$key])) {
                wp_safe_redirect(add_query_arg('pendaftaran', 'invalid', $redirect));
                exit;
            }
        }
    }

    if (! is_email($data['email']) || ! fc_is_valid_phone($data['telepon'])) {
        wp_safe_redirect(add_query_arg('pendaftaran', 'invalid', $redirect));
        exit;
    }

    // Every registration points at a real, still-open training.
    $training = get_post($data['pelatihan_id']);

    if (! $training || $training->post_type !== 'pelatihan') {
        wp_safe_redirect(add_query_arg('pendaftaran', 'invalid', $redirect));
        exit;
    }

    if (fc_pelatihan_expired($training->ID)) {
        wp_safe_redirect(add_query_arg('pendaftaran', 'expired', $redirect));
        exit;
    }

    $data['pelatihan'] = $training->post_title;

    $postId = wp_insert_post([
        'post_type'   => 'pendaftaran',
        'post_status' => 'publish',
        'post_title'  => sprintf('%s — %s', $data['nama'], $data['perusahaan']),
        'meta_input'  => [
            '_fc_nama'         => $data['nama'],
            '_fc_perusahaan'   => $data['perusahaan'],
            '_fc_email'        => $data['email'],
            '_fc_telepon'      => $data['telepon'],
            '_fc_pelatihan'    => $data['pelatihan'],
            '_fc_pelatihan_id' => $training ? $training->ID : 0,
            '_fc_peserta'      => $data['peserta'],
            '_fc_pesan'        => $data['pesan'],
            '_fc_sumber'       => wp_get_referer() ?: home_url('/'),
        ],
    ], true);

    if (is_wp_error($postId)) {
        wp_safe_redirect(add_query_arg('pendaftaran', 'failed', $redirect));
        exit;
    }

    $to = fc_option('fc_contact_email', (string) get_option('admin_email'));
    $body = sprintf(
        "Pendaftaran pelatihan baru\n\nNama: %s\nPerusahaan: %s\nEmail: %s\nNo HP: %s\nPelatihan: %s\nJumlah peserta: %s\nPesan:\n%s",
        $data['nama'],
        $data['perusahaan'],
        $data['email'],
        $data['telepon'],
        $data['pelatihan'],
        $data['peserta'],
        $data['pesan']
    );

    wp_mail($to, __('Pendaftaran pelatihan baru', 'fresh-consultant'), $body, [
        'Reply-To: ' . $data['email'],
    ]);

    wp_safe_redirect(add_query_arg('pendaftaran', 'success', $redirect));
    exit;
}

function fc_registration_notice(): string
{
    $status = isset($_GET['pendaftaran']) ? sanitize_key(wp_unslash($_GET['pendaftaran'])) : '';

    return match ($status) {
        'success' => __('Terima kasih. Pendaftaran Anda sudah kami terima dan tim akan menghubungi Anda.', 'fresh-consultant'),
        'invalid' => __('Mohon lengkapi field wajib dan gunakan email serta nomor HP yang valid.', 'fresh-consultant'),
        'expired' => __('Jadwal pelatihan yang Anda pilih sudah berakhir.', 'fresh-consultant'),
        'failed'  => __('Pendaftaran gagal disimpan. Silakan coba lagi atau hubungi kami lewat telepon.', 'fresh-consultant'),
        default   => '',
    };
}
