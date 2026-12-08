<?php
/**
 * Self-check for the content helpers and validation rules.
 * Run from the WordPress root: php wp-content/themes/fresh-consultant/tests/helpers.php
 *
 * @package FreshConsultant
 */

require_once dirname(__DIR__, 4) . '/wp-load.php';

$failures = 0;

function check(string $label, bool $ok): void
{
    global $failures;
    if (! $ok) {
        $failures++;
        fwrite(STDERR, "FAIL: {$label}\n");
        return;
    }
    echo "ok: {$label}\n";
}

check('fc_parse_lines drops blanks', fc_parse_lines("Satu\n\n  Dua  \r\n") === ['Satu', 'Dua']);

$modul = fc_parse_modul("Kelompok Dasar | A; B\nKelompok Penunjang | C");
check('fc_parse_modul splits groups', count($modul) === 2);
check('fc_parse_modul splits items', $modul[0]['items'] === ['A', 'B']);
check('fc_parse_modul keeps group title', $modul[1]['title'] === 'Kelompok Penunjang');

check('fc_format_date formats Indonesian date', fc_format_date('2026-09-12') === '12 September 2026');
check('fc_format_date rejects garbage', fc_format_date('') === '');

check('phone accepts local format', fc_is_valid_phone('0812 3456 7890'));
check('phone accepts +62 format', fc_is_valid_phone('+62 812-3456-7890'));
check('phone rejects letters', ! fc_is_valid_phone('0812abc7890'));
check('phone rejects too few digits', ! fc_is_valid_phone('0812'));

$training = get_posts(['post_type' => 'pelatihan', 'numberposts' => 1])[0] ?? null;
check('demo content exists', $training instanceof WP_Post);
check('fc_pelatihan_options offers trainings by id', $training && isset(fc_pelatihan_options()[$training->ID]));

check('archive hero text has defaults', fc_option('fc_archive_hero_title') !== '' && fc_option('fc_archive_hero_eyebrow') !== '');

if ($training) {
    $backup = [
        fc_pelatihan_meta($training->ID, 'fc_tanggal_mulai'),
        fc_pelatihan_meta($training->ID, 'fc_tanggal_selesai'),
    ];

    update_post_meta($training->ID, 'fc_tanggal_mulai', '2026-09-12');
    update_post_meta($training->ID, 'fc_tanggal_selesai', '2026-09-16');
    check('fc_tanggal_range joins a same-month range', fc_tanggal_range($training->ID) === '12 – 16 September 2026');
    check('fc_pelatihan_expired reads a past range', fc_pelatihan_expired($training->ID));

    update_post_meta($training->ID, 'fc_tanggal_selesai', '2026-10-02');
    check('fc_tanggal_range spans months', fc_tanggal_range($training->ID) === '12 Sep – 2 Okt 2026');

    delete_post_meta($training->ID, 'fc_tanggal_selesai');
    check('fc_tanggal_range handles a single day', fc_tanggal_range($training->ID) === '12 September 2026');

    update_post_meta($training->ID, 'fc_tanggal_mulai', $backup[0]);
    update_post_meta($training->ID, 'fc_tanggal_selesai', $backup[1]);

    check('fc_pelatihan_expired is false for an upcoming demo', ! fc_pelatihan_expired($training->ID));

    $category = fc_term_name($training->ID, 'kategori_pelatihan');
    $city = fc_term_name($training->ID, 'lokasi_pelatihan');
    check('fc_pelatihan_meta_line joins category and city', fc_pelatihan_meta_line($training->ID) === "{$category} | {$city}");
    check('fc_pelatihan_method returns a non-empty badge', fc_pelatihan_method($training->ID) !== '');
    check('fc_pelatihan_thumbnail_url always resolves', fc_pelatihan_thumbnail_url($training->ID) !== '');
}

check('fc_social_networks ships five links', count(fc_social_networks()) === 5);
check('fc_social_networks has an icon for each network', array_reduce(
    fc_social_networks(),
    static fn (bool $carry, array $network): bool => $carry && is_file(get_template_directory() . '/assets/img/' . $network['icon']),
    true
));

$dropdown = fc_filter_dropdown('lokasi_pelatihan', 'Lokasi', ['jakarta' => 'Jakarta'], 'jakarta');
check('fc_filter_dropdown marks the selection', str_contains($dropdown, 'value="jakarta" checked'));
check('fc_filter_dropdown names the trigger after the selection', str_contains($dropdown, 'data-label="Lokasi">Lokasi: Jakarta</span>'));
check('fc_filter_dropdown flags a chosen filter', str_contains($dropdown, 'data-chosen'));
check('fc_filter_dropdown renders nothing without options', fc_filter_dropdown('x', 'X', []) === '');

$query = fc_pelatihan_query(['lokasi_pelatihan' => 'tidak-ada'], 12, 1);
check('fc_pelatihan_query filters to nothing', $query->found_posts === 0);

$sertifikasi = fc_pelatihan_query(['sertifikasi_pelatihan' => 'sertifikasi'], 12, 1);
check('fc_pelatihan_query splits sertifikasi', $sertifikasi->found_posts > 12);
check('sertifikasi listing needs more than one page', $sertifikasi->max_num_pages > 1);

check('demo seed leaves non sertifikasi empty', fc_pelatihan_query(['sertifikasi_pelatihan' => 'non-sertifikasi'], 12, 1)->found_posts === 0);

check('fc_page_url resolves the registration page', fc_page_url('pendaftaran') !== home_url('/'));

echo $failures === 0 ? "\nall checks passed\n" : "\n{$failures} check(s) failed\n";
exit($failures === 0 ? 0 : 1);
