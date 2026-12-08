<?php
/**
 * Short request form for the detail sidebar.
 * Expects $args['pelatihan_id'], $args['expired'], $args['compact'].
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$fc_pelatihan_id = (int) ($args['pelatihan_id'] ?? 0);
$fc_expired = ! empty($args['expired']);
$fc_compact = ! empty($args['compact']);
$fc_fields = [
    'nama'       => ['label' => __('Nama Lengkap', 'fresh-consultant'), 'placeholder' => __('Masukkan nama lengkap Anda', 'fresh-consultant'), 'required' => true, 'type' => 'text'],
    'perusahaan' => ['label' => __('Nama Perusahaan', 'fresh-consultant'), 'placeholder' => __('Masukkan nama perusahaan', 'fresh-consultant'), 'required' => true, 'type' => 'text'],
    'email'      => ['label' => __('Email', 'fresh-consultant'), 'placeholder' => __('Masukkan email Anda', 'fresh-consultant'), 'required' => true, 'type' => 'email'],
    'telepon'    => ['label' => __('No Hp', 'fresh-consultant'), 'placeholder' => __('Contoh: 0812 3456 7890', 'fresh-consultant'), 'required' => true, 'type' => 'tel'],
    'pesan'      => ['label' => __('Pesan', 'fresh-consultant'), 'placeholder' => __('Tulis pesan Anda', 'fresh-consultant'), 'required' => false, 'type' => 'textarea'],
];
?>
<?php $fc_notice = fc_registration_notice(); ?>
<?php if ($fc_notice !== '') : ?>
    <p class="register__notice" role="status" data-dialog-fallback><?php echo esc_html($fc_notice); ?></p>
<?php endif; ?>
<?php if ($fc_expired) : ?>
    <div class="request-form request-form--compact request-form--closed">
        <p class="request-form__closed-title"><?php esc_html_e('Pendaftaran ditutup', 'fresh-consultant'); ?></p>
        <p class="request-form__closed-text"><?php esc_html_e('Jadwal pelatihan ini sudah berakhir. Hubungi kami untuk info jadwal berikutnya.', 'fresh-consultant'); ?></p>
        <a class="btn btn--block" href="mailto:<?php echo esc_attr(fc_option('fc_footer_email')); ?>"><?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?></a>
    </div>
<?php else : ?>
    <form class="request-form<?php echo $fc_compact ? ' request-form--compact' : ''; ?>" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-validate>
        <input type="hidden" name="action" value="<?php echo esc_attr(FC_REGISTRATION_ACTION); ?>">
        <?php wp_nonce_field(FC_REGISTRATION_ACTION, 'fc_registration_nonce'); ?>
        <input type="hidden" name="pelatihan_id" value="<?php echo esc_attr((string) $fc_pelatihan_id); ?>">
        <div class="request-form__honeypot" aria-hidden="true">
            <label for="request-website">Website</label>
            <input type="text" id="request-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <?php foreach ($fc_fields as $fc_key => $fc_field) : ?>
            <?php
            $fc_id = 'request-' . $fc_key;
            $fc_attrs = sprintf(
                'id="%s" name="%s" placeholder="%s"%s',
                esc_attr($fc_id),
                esc_attr($fc_key),
                esc_attr($fc_field['placeholder']),
                $fc_field['required'] ? ' required aria-required="true"' : ''
            );
            ?>
            <div class="field<?php echo $fc_compact ? '' : ' field--lg'; ?>">
                <label class="field__label" for="<?php echo esc_attr($fc_id); ?>">
                    <?php echo esc_html($fc_field['label']); ?>
                    <?php if ($fc_field['required']) : ?><span class="req" aria-hidden="true">*</span><?php endif; ?>
                </label>

                <?php if ($fc_field['type'] === 'textarea') : ?>
                    <textarea class="field__input" <?php echo $fc_attrs; ?> rows="3"></textarea>
                <?php elseif ($fc_field['type'] === 'tel') : ?>
                    <input class="field__input" type="tel" inputmode="numeric" autocomplete="tel" pattern="[0-9+()\s-]{8,20}" data-rule="phone" <?php echo $fc_attrs; ?>>
                <?php else : ?>
                    <input class="field__input" type="<?php echo esc_attr($fc_field['type']); ?>" <?php echo $fc_field['type'] === 'email' ? 'autocomplete="email"' : ''; ?> <?php echo $fc_attrs; ?>>
                <?php endif; ?>

                <p class="field__error" data-error-for="<?php echo esc_attr($fc_key); ?>" role="alert"></p>
            </div>
        <?php endforeach; ?>

        <button class="btn btn--block" type="submit"><?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?></button>
    </form>
<?php endif; ?>
