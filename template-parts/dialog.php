<?php
/**
 * Result dialog for a finished registration. Expects $args['status'].
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_status = (string) ($args['status'] ?? '');
$fc_copy = [
    'success' => [
        'title' => __('Pendaftaran Terkirim', 'fresh-consultant'),
        'text'  => __('Terima kasih. Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant'),
    ],
    'expired' => [
        'title' => __('Pendaftaran Ditutup', 'fresh-consultant'),
        'text'  => __('Jadwal pelatihan ini sudah berakhir. Silakan pilih pelatihan lain atau hubungi kami.', 'fresh-consultant'),
    ],
    'invalid' => [
        'title' => __('Data Belum Lengkap', 'fresh-consultant'),
        'text'  => __('Periksa kembali email dan nomor HP Anda, lalu kirim ulang formulir.', 'fresh-consultant'),
    ],
    'failed' => [
        'title' => __('Pendaftaran Gagal', 'fresh-consultant'),
        'text'  => __('Pendaftaran gagal disimpan. Silakan coba lagi atau hubungi kami lewat telepon.', 'fresh-consultant'),
    ],
];

if (! isset($fc_copy[$fc_status])) {
    return;
}

$fc_ok = $fc_status === 'success';
?>
<dialog class="dialog" data-dialog="<?php echo esc_attr($fc_status); ?>">
    <div class="dialog__body">
        <span class="dialog__icon<?php echo $fc_ok ? ' dialog__icon--success' : ' dialog__icon--danger'; ?>" aria-hidden="true">
            <?php echo fc_icon($fc_ok ? 'check' : 'close'); ?>
        </span>

        <h2 class="dialog__title"><?php echo esc_html($fc_copy[$fc_status]['title']); ?></h2>
        <p class="dialog__text"><?php echo esc_html($fc_copy[$fc_status]['text']); ?></p>

        <div class="dialog__actions">
            <?php if ($fc_ok) : ?>
                <a class="btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Kembali ke Beranda', 'fresh-consultant'); ?></a>
            <?php else : ?>
                <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('pelatihan') ?: home_url('/')); ?>"><?php esc_html_e('Lihat Pelatihan', 'fresh-consultant'); ?></a>
            <?php endif; ?>

            <button class="btn btn--ghost" type="button" data-dialog-close><?php esc_html_e('Tutup', 'fresh-consultant'); ?></button>
        </div>
    </div>
</dialog>
