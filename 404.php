<?php
/**
 * Fallback template.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();
?>
<div class="page-head">
    <div class="container">
        <h1 class="h1 page-head__title"><?php esc_html_e('Halaman tidak ditemukan', 'fresh-consultant'); ?></h1>
        <p class="page-head__lead"><?php esc_html_e('Halaman yang Anda cari sudah dipindahkan atau tidak tersedia.', 'fresh-consultant'); ?></p>
    </div>
</div>

<div class="container page__body">
    <a class="btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Kembali ke beranda', 'fresh-consultant'); ?></a>
</div>
<?php get_footer(); ?>
