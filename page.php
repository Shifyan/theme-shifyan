<?php
/**
 * Generic page.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();
?>
<article class="page">
    <header class="page-head">
        <div class="container">
            <h1 class="h1 page-head__title"><?php the_title(); ?></h1>
        </div>
    </header>

    <div class="container page__body">
        <div class="prose"><?php the_content(); ?></div>
    </div>
</article>
<?php get_footer(); ?>
