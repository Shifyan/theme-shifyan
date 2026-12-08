<?php
/**
 * Hero band over a photo. Expects $args['eyebrow'], 'title', 'lead' (optional),
 * 'cta_label' + 'cta_url' (optional) and 'image'.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$args = is_array($args ?? null) ? $args : [];

$fc_eyebrow = (string) ($args['eyebrow'] ?? '');
$fc_title = (string) ($args['title'] ?? '');
$fc_lead = (string) ($args['lead'] ?? '');
$fc_cta_label = (string) ($args['cta_label'] ?? '');
$fc_cta_url = (string) ($args['cta_url'] ?? '');
$fc_image = (string) ($args['image'] ?? 'hero.jpg');
$fc_image_key = (string) ($args['image_key'] ?? 'fc_hero_image');
?>
<section class="hero">
    <img class="hero__photo" src="<?php echo esc_url(fc_option_image($fc_image_key, $fc_image)); ?>" alt="" width="1920" height="1080" fetchpriority="high">
    <div class="container hero__inner">
        <div class="hero__content">
            <?php if ($fc_eyebrow !== '') : ?>
                <p class="hero__eyebrow"><?php echo esc_html($fc_eyebrow); ?></p>
            <?php endif; ?>
            <div class="hero__headline-row">
                <span class="hero__accent" aria-hidden="true"></span>
                <h1 class="hero__title"><?php echo nl2br(esc_html($fc_title)); ?></h1>
            </div>
            <?php if ($fc_lead !== '') : ?>
                <p class="hero__lead"><?php echo esc_html($fc_lead); ?></p>
            <?php endif; ?>
            <?php if ($fc_cta_label !== '' && $fc_cta_url !== '') : ?>
                <a class="btn" href="<?php echo esc_url($fc_cta_url); ?>"><?php echo esc_html($fc_cta_label); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
