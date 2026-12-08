<?php
/**
 * Fallback template required by WordPress.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();
?>
<div class="page-head">
    <div class="container">
        <h1 class="h1 page-head__title"><?php echo esc_html(wp_get_document_title()); ?></h1>
    </div>
</div>

<div class="section section--listing">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="course-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/card-course', null, ['post_id' => get_the_ID()]); ?>
                <?php endwhile; ?>
            </div>
            <?php
            global $wp_query;
            echo fc_pagination($wp_query);
            ?>
        <?php else : ?>
            <?php get_template_part('template-parts/empty-state'); ?>
        <?php endif; ?>
    </div>
</div>
<?php get_footer(); ?>
