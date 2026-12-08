<?php
/**
 * Single training detail.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();

    $fc_id = get_the_ID();
    $fc_tanggal = fc_tanggal_range($fc_id);
    $fc_metode = fc_pelatihan_method($fc_id);
    $fc_lokasi = fc_term_name($fc_id, 'lokasi_pelatihan');
    $fc_catatan = fc_pelatihan_catatan($fc_id);
    $fc_thumbnail = get_the_post_thumbnail_url($fc_id, 'fc-photo') ?: fc_option_image('fc_detail_image', 'course.jpg');
    $fc_expired = fc_pelatihan_expired($fc_id);

    $fc_modul = fc_parse_modul(fc_pelatihan_meta($fc_id, 'fc_modul'));
    $fc_persyaratan = fc_parse_lines(fc_pelatihan_meta($fc_id, 'fc_persyaratan'));
    $fc_fasilitas = fc_parse_lines(fc_pelatihan_meta($fc_id, 'fc_fasilitas'));
    $fc_metode_belajar = fc_parse_lines(fc_pelatihan_meta($fc_id, 'fc_metode_belajar'));
    $fc_jadwal = fc_parse_lines(fc_pelatihan_meta($fc_id, 'fc_jadwal'));

    $fc_sections = [
        'overview'    => __('Overview', 'fresh-consultant'),
        'kurikulum'   => __('Kurikulum', 'fresh-consultant'),
        'persyaratan' => __('Persyaratan', 'fresh-consultant'),
        'fasilitas'   => __('Fasilitas', 'fresh-consultant'),
        'metode'      => __('Training Method', 'fresh-consultant'),
        'jadwal'      => __('Jadwal', 'fresh-consultant'),
    ];

    $fc_related = new WP_Query([
        'post_type'      => 'pelatihan',
        'posts_per_page' => 3,
        'post__not_in'   => [$fc_id],
        'orderby'        => 'rand',
        'no_found_rows'  => true,
    ]);
    ?>

    <section class="detail-hero">
        <div class="container detail-hero__inner">
            <div class="detail-hero__left">
                <h1 class="h1 detail-hero__title"><?php the_title(); ?></h1>

                <?php if ($fc_catatan !== '') : ?>
                    <p class="detail-hero__badge">
                        <?php echo fc_icon('check'); ?>
                        <span><?php echo esc_html($fc_catatan); ?></span>
                    </p>
                <?php endif; ?>

                <?php if ($fc_expired) : ?>
                    
                <?php else : ?>
                    <a class="btn" href="<?php echo esc_url(add_query_arg('pelatihan_id', $fc_id, fc_page_url('pendaftaran'))); ?>"><?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?></a>
                <?php endif; ?>
            </div>

            <figure class="detail-hero__media">
                <img src="<?php echo esc_url($fc_thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="500" height="380">
            </figure>
        </div>
    </section>

    <section class="meta-bar">
        <div class="container">
            <dl class="meta-bar__list">
                <?php if ($fc_tanggal !== '') : ?>
                    <div class="meta-bar__item">
                        <?php echo fc_icon('calendar'); ?>
                        <div>
                            <dt class="visually-hidden"><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></dt>
                            <dd><?php echo esc_html($fc_tanggal); ?></dd>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($fc_metode !== '') : ?>
                    <div class="meta-bar__item">
                        <?php echo fc_icon('presentation'); ?>
                        <div>
                            <dt class="visually-hidden"><?php esc_html_e('Metode', 'fresh-consultant'); ?></dt>
                            <dd><?php echo esc_html($fc_metode); ?></dd>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($fc_lokasi !== '') : ?>
                    <div class="meta-bar__item">
                        <?php echo fc_icon('pin'); ?>
                        <div>
                            <dt class="visually-hidden"><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></dt>
                            <dd><?php echo esc_html($fc_lokasi); ?></dd>
                        </div>
                    </div>
                <?php endif; ?>
            </dl>
        </div>
    </section>

    <div class="tabs" data-tabs>
        <div class="container">
            <div class="tabs__row" role="tablist" aria-label="<?php esc_attr_e('Bagian pelatihan', 'fresh-consultant'); ?>">
                <?php $fc_first = true; ?>
                <?php foreach ($fc_sections as $fc_key => $fc_label) : ?>
                    <a
                        class="tabs__tab<?php echo $fc_first ? ' is-active' : ''; ?>"
                        href="#<?php echo esc_attr($fc_key); ?>"
                        role="tab"
                        aria-selected="<?php echo $fc_first ? 'true' : 'false'; ?>"
                        data-tab
                    ><?php echo esc_html($fc_label); ?></a>
                    <?php $fc_first = false; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="container detail-layout">
        <article class="detail-content">
            <section class="detail-section" id="overview" data-tab-panel>
                <h2 class="h2 detail-section__title"><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></h2>
                <div class="prose"><?php the_content(); ?></div>
            </section>

            <?php if ($fc_modul !== []) : ?>
                <section class="detail-section" id="kurikulum" data-tab-panel>
                    <h2 class="h3 detail-section__title"><?php esc_html_e('Modul yang Dipelajari', 'fresh-consultant'); ?></h2>

                    <div class="accordion" data-accordion>
                        <?php foreach ($fc_modul as $fc_index => $fc_group) : ?>
                            <div class="accordion__item<?php echo $fc_index === 0 ? ' is-open' : ''; ?>">
                                <button class="accordion__header" type="button" aria-expanded="<?php echo $fc_index === 0 ? 'true' : 'false'; ?>">
                                    <span class="accordion__label"><?php echo esc_html($fc_group['title']); ?></span>
                                    <?php echo fc_chevron('accordion__chevron'); ?>
                                </button>
                                <div class="accordion__panel">
                                    <ul class="check-list">
                                        <?php foreach ($fc_group['items'] as $fc_item) : ?>
                                            <li class="check-list__item">
                                                <?php echo fc_icon('check', 'icon check-list__icon'); ?>
                                                <span><?php echo esc_html($fc_item); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php foreach ([
                'persyaratan' => [__('Persyaratan Peserta', 'fresh-consultant'), $fc_persyaratan],
                'fasilitas'   => [__('Fasilitas', 'fresh-consultant'), $fc_fasilitas],
                'metode'      => [__('Training Method', 'fresh-consultant'), $fc_metode_belajar],
            ] as $fc_key => [$fc_label, $fc_items]) : ?>
                <?php if ($fc_items === []) : ?>
                    <?php continue; ?>
                <?php endif; ?>
                <section class="detail-section" id="<?php echo esc_attr($fc_key); ?>" data-tab-panel>
                    <h2 class="h3 detail-section__title"><?php echo esc_html($fc_label); ?></h2>
                    <ul class="list-block">
                        <?php foreach ($fc_items as $fc_item) : ?>
                            <li class="list-block__item">
                                <?php echo fc_icon('check', 'icon check-list__icon'); ?>
                                <span><?php echo esc_html($fc_item); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>

            <?php if ($fc_jadwal !== []) : ?>
                <section class="detail-section" id="jadwal" data-tab-panel>
                    <h2 class="h3 detail-section__title"><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h2>

                    <div class="schedule-table">
                        <div class="schedule-table__head">
                            <span><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></span>
                            <span><?php esc_html_e('Tempat', 'fresh-consultant'); ?></span>
                            <span><?php esc_html_e('Kota', 'fresh-consultant'); ?></span>
                        </div>
                        <?php foreach ($fc_jadwal as $fc_row) : ?>
                            <?php $fc_cells = array_pad(array_map('trim', explode('|', $fc_row)), 3, '-'); ?>
                            <div class="schedule-table__row">
                                <span><?php echo esc_html($fc_cells[0]); ?></span>
                                <span><?php echo esc_html($fc_cells[1] ?: '-'); ?></span>
                                <span><?php echo esc_html($fc_cells[2] ?: '-'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </article>

        <aside class="detail-sidebar">
            <?php get_template_part('template-parts/form-request', null, [
                'pelatihan_id' => $fc_id,
                'expired' => $fc_expired,
                'compact' => true,
            ]); ?>
        </aside>
    </div>

    <?php if ($fc_related->have_posts()) : ?>
        <section class="section section--band section--related">
            <div class="container">
                <div class="section-head" data-reveal>
                    <h2 class="h2 section-head__title"><?php esc_html_e('Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant'); ?></h2>
                </div>

                <div class="course-grid">
                    <?php while ($fc_related->have_posts()) : $fc_related->the_post(); ?>
                        <?php get_template_part('template-parts/card-course', null, ['post_id' => get_the_ID()]); ?>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
