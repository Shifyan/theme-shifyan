<?php
/**
 * Empty state. Pass compact for use inside a listing section.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_compact = ! empty($args['compact']);
?>
<div class="empty-state<?php echo $fc_compact ? ' empty-state--compact' : ''; ?>">
    <p class="empty-state__title"><?php esc_html_e('Belum ada pelatihan yang cocok', 'fresh-consultant'); ?></p>
    <p class="empty-state__text"><?php esc_html_e('Coba ubah kata kunci atau filter, atau hubungi kami untuk kebutuhan pelatihan khusus.', 'fresh-consultant'); ?></p>
    <?php if (! $fc_compact) : ?>
        <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('pelatihan') ?: home_url('/')); ?>"><?php esc_html_e('Lihat semua pelatihan', 'fresh-consultant'); ?></a>
    <?php endif; ?>
</div>
