<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Multi-step registration form. Steps are enhanced with JS; without JS the
 * same fields submit in one go, so nothing is lost.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();

$fc_notice = fc_registration_notice();
$fc_steps = fc_registration_steps();
$fc_fields = fc_registration_fields();
$fc_selected_id = isset($_GET['pelatihan_id']) ? absint(wp_unslash($_GET['pelatihan_id'])) : 0;
$fc_selected = $fc_selected_id > 0 ? get_post($fc_selected_id) : null;

if (! $fc_selected || $fc_selected->post_type !== 'pelatihan') {
    $fc_selected = null;
    $fc_selected_id = 0;
}

$fc_preselect = $fc_selected ? $fc_selected->post_title : '';
$fc_selected_expired = $fc_selected !== null && fc_pelatihan_expired($fc_selected->ID);
?>

<div class="register" data-register>
    <div class="container register__container">
        <div class="register__card<?php echo $fc_selected_expired ? ' register__card--closed' : ''; ?>">
            <aside class="register__aside">
                <span class="register__aside-gradient" aria-hidden="true"></span>
                <span class="register__aside-arc" aria-hidden="true"></span>
                <img class="register__aside-photo" src="<?php echo esc_url(fc_option_image('fc_register_image', 'worker-removebg-preview.png')); ?>" alt="" width="800" height="737" loading="lazy">

                <div class="register__aside-copy">
                    <h1 class="register__aside-title"><?php echo nl2br(esc_html__("Pendaftaran\nPelatihan", 'fresh-consultant')); ?></h1>
                    <p class="register__aside-subtitle"><?php esc_html_e('Lengkapi data secara bertahap', 'fresh-consultant'); ?></p>
                </div>
            </aside>

            <div class="register__panel">
                <h2 class="register__heading"><?php esc_html_e('Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant'); ?></h2>

                <?php if ($fc_notice !== '') : ?>
                    <p class="register__notice" role="status" data-dialog-fallback><?php echo esc_html($fc_notice); ?></p>
                <?php endif; ?>

                <?php if ($fc_selected_expired) : ?>
                    <p class="register__notice register__notice--danger" role="status">
                        <?php echo esc_html(sprintf(
                            /* translators: %s: training title */
                            __('Jadwal "%s" sudah berakhir, pendaftaran ditutup. Silakan pilih pelatihan lain atau hubungi kami.', 'fresh-consultant'),
                            $fc_preselect
                        )); ?>
                    </p>
                    <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('pelatihan') ?: home_url('/')); ?>"><?php esc_html_e('Lihat Pelatihan Lain', 'fresh-consultant'); ?></a>
                <?php else : ?>
                    <div class="progress" data-progress>
                        <div class="progress__bars">
                            <?php foreach ($fc_steps as $fc_index => $fc_label) : ?>
                                <span class="progress__bar<?php echo $fc_index === 0 ? ' is-done' : ''; ?>" data-progress-bar></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="progress__labels">
                            <span class="progress__counter"><?php esc_html_e('Langkah', 'fresh-consultant'); ?> <span data-progress-step>1</span> <?php esc_html_e('dari', 'fresh-consultant'); ?> <?php echo count($fc_steps); ?></span>
                            <span class="progress__cue" data-progress-cue><?php echo esc_html(reset($fc_steps)); ?></span>
                        </div>
                    </div>

                    <form class="register__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate data-register-form data-validate>
                        <input type="hidden" name="action" value="<?php echo esc_attr(FC_REGISTRATION_ACTION); ?>">
                        <?php wp_nonce_field(FC_REGISTRATION_ACTION, 'fc_registration_nonce'); ?>
                        <div class="request-form__honeypot" aria-hidden="true">
                            <label for="register-website">Website</label>
                            <input type="text" id="register-website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <?php foreach ($fc_steps as $fc_step => $fc_label) : ?>
                            <fieldset class="register__step<?php echo $fc_step === 'step1' ? ' is-active' : ''; ?>" data-step="<?php echo esc_attr($fc_step); ?>">
                                <legend class="register__legend">
                                    <?php echo esc_html($fc_label); ?>
                                </legend>
                                <hr class="register__rule">

                                <?php if ($fc_step === 'step3') : ?>
                                    <dl class="register__summary" data-register-summary></dl>
                                <?php endif; ?>

                                <div class="register__fields<?php echo $fc_step === 'step1' ? ' register__fields--split' : ''; ?>">
                                    <?php foreach ($fc_fields[$fc_step] as $fc_key => $fc_field) : ?>
                                        <?php
                                        $fc_id = 'register-' . $fc_key;
                                        $fc_value = $fc_key === 'pelatihan_id' ? (string) $fc_selected_id : '';
                                        $fc_span = in_array($fc_key, ['perusahaan', 'pesan', 'nama', 'email'], true) ? ' register__field--full' : '';
                                        $fc_type = $fc_field['type'] ?? 'text';
                                        ?>
                                        <div class="field field--lg register__field<?php echo $fc_span; ?>">
                                            <label class="field__label" for="<?php echo esc_attr($fc_id); ?>">
                                                <?php echo esc_html($fc_field['label']); ?>
                                                <?php if (! empty($fc_field['required'])) : ?><span class="req" aria-hidden="true">*</span><?php endif; ?>
                                            </label>

                                            <?php if ($fc_type === 'combo') : ?>
                                                <select
                                                    class="field__input"
                                                    id="<?php echo esc_attr($fc_id); ?>"
                                                    name="<?php echo esc_attr($fc_key); ?>"
                                                    data-combo
                                                    data-placeholder="<?php esc_attr_e('Cari judul pelatihan...', 'fresh-consultant'); ?>"
                                                    data-summary="<?php echo esc_attr($fc_field['label']); ?>"
                                                    <?php echo ! empty($fc_field['required']) ? 'required aria-required="true"' : ''; ?>
                                                >
                                                    <option value=""><?php esc_html_e('Pilih pelatihan', 'fresh-consultant'); ?></option>
                                                    <?php foreach (fc_pelatihan_options() as $fc_training_id => $fc_training_title) : ?>
                                                        <option value="<?php echo esc_attr((string) $fc_training_id); ?>"<?php selected($fc_selected_id, $fc_training_id); ?><?php echo fc_pelatihan_expired($fc_training_id) ? ' disabled' : ''; ?>><?php echo esc_html($fc_training_title); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php elseif ($fc_type === 'textarea') : ?>
                                                <textarea class="field__input" id="<?php echo esc_attr($fc_id); ?>" name="<?php echo esc_attr($fc_key); ?>" rows="3" placeholder="<?php echo esc_attr($fc_field['placeholder']); ?>"><?php echo esc_textarea($fc_value); ?></textarea>
                                            <?php elseif ($fc_type === 'tel') : ?>
                                                <input
                                                    class="field__input"
                                                    id="<?php echo esc_attr($fc_id); ?>"
                                                    name="<?php echo esc_attr($fc_key); ?>"
                                                    type="tel"
                                                    inputmode="numeric"
                                                    autocomplete="tel"
                                                    pattern="[0-9+()\s-]{8,20}"
                                                    data-rule="phone"
                                                    value="<?php echo esc_attr($fc_value); ?>"
                                                    placeholder="<?php echo esc_attr($fc_field['placeholder']); ?>"
                                                    data-summary="<?php echo esc_attr($fc_field['label']); ?>"
                                                    <?php echo ! empty($fc_field['required']) ? 'required aria-required="true"' : ''; ?>
                                                >
                                            <?php else : ?>
                                                <input
                                                    class="field__input"
                                                    id="<?php echo esc_attr($fc_id); ?>"
                                                    name="<?php echo esc_attr($fc_key); ?>"
                                                    type="<?php echo esc_attr($fc_type); ?>"
                                                    value="<?php echo esc_attr($fc_value); ?>"
                                                    placeholder="<?php echo esc_attr($fc_field['placeholder']); ?>"
                                                    data-summary="<?php echo esc_attr($fc_field['label']); ?>"
                                                    <?php echo ! empty($fc_field['required']) ? 'required aria-required="true"' : ''; ?>
                                                >
                                            <?php endif; ?>

                                            <p class="field__error" data-error-for="<?php echo esc_attr($fc_key); ?>" role="alert"></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="register__actions">
                                    <?php if ($fc_step !== 'step1') : ?>
                                        <button class="btn btn--ghost" type="button" data-step-prev><?php esc_html_e('Sebelumnya', 'fresh-consultant'); ?></button>
                                    <?php endif; ?>

                                    <?php if ($fc_step === 'step3') : ?>
                                        <button class="btn" type="submit"><?php esc_html_e('Kirim Pendaftaran', 'fresh-consultant'); ?></button>
                                    <?php else : ?>
                                        <button class="btn" type="button" data-step-next>
                                            <?php esc_html_e('Selanjutnya', 'fresh-consultant'); ?>
                                            <?php echo fc_icon('chevron-right'); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </fieldset>
                        <?php endforeach; ?>

                        <noscript>
                            <p class="register__notice"><?php esc_html_e('Formulir dikirim sekaligus. Isi semua field wajib sebelum mengirim.', 'fresh-consultant'); ?></p>
                        </noscript>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
