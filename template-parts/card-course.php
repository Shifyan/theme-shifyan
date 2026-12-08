<?php
/**
 * Training card. Expects $args['post_id'].
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_id = (int) ($args['post_id'] ?? get_the_ID());
$fc_meta = fc_pelatihan_meta_line($fc_id);
$fc_date = fc_tanggal_range($fc_id);
?>
<article class="course-card" data-reveal>
    <a class="course-card__link" href="<?php echo esc_url(fc_pelatihan_url($fc_id)); ?>">
        <span class="visually-hidden"><?php echo esc_html(get_the_title($fc_id)); ?></span>
    </a>

    <div class="course-card__media">
        <img class="course-card__photo" src="<?php echo esc_url(fc_pelatihan_thumbnail_url($fc_id)); ?>" alt="" width="84" height="92" loading="lazy">
        <span class="badge badge--method course-card__badge"><?php echo esc_html(fc_pelatihan_method($fc_id)); ?></span>
    </div>

    <div class="course-card__content">
        <h3 class="course-card__title"><?php echo esc_html(get_the_title($fc_id)); ?></h3>

        <?php if ($fc_meta !== '') : ?>
            <p class="course-card__meta"><?php echo esc_html($fc_meta); ?></p>
        <?php endif; ?>

        <?php if ($fc_date !== '') : ?>
            <p class="course-card__date">
                <?php echo fc_icon('calendar', 'icon course-card__date-icon'); ?>
                <span><?php echo esc_html($fc_date); ?></span>
            </p>
        <?php endif; ?>
    </div>
</article>
