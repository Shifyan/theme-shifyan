<?php
/**
 * Assets.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

function fc_asset_version(string $relative): string
{
    $file = get_template_directory() . '/' . ltrim($relative, '/');

    return file_exists($file) ? (string) filemtime($file) : FC_VERSION;
}

add_action('wp_enqueue_scripts', 'fc_enqueue_assets');

function fc_enqueue_assets(): void
{
    $uri = get_template_directory_uri();

    wp_enqueue_style(
        'fc-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        [],
        null
    );

    foreach (['base', 'layout', 'components', 'pages', 'print'] as $sheet) {
        wp_enqueue_style(
            "fc-{$sheet}",
            "{$uri}/assets/css/{$sheet}.css",
            ['fc-fonts'],
            fc_asset_version("assets/css/{$sheet}.css"),
            $sheet === 'print' ? 'print' : 'all'
        );
    }

    wp_enqueue_script(
        'fc-main',
        "{$uri}/assets/js/main.js",
        [],
        fc_asset_version('assets/js/main.js'),
        ['strategy' => 'defer', 'in_footer' => true]
    );
}

/**
 * Fallback favicon; core's Site Icon wins once an admin uploads one.
 */
add_action('wp_head', function (): void {
    if (has_site_icon()) {
        return;
    }

    printf('<link rel="icon" href="%s" type="image/png" sizes="512x512">' . "\n", esc_url(fc_asset('img/favicon.png')));
}, 5);

add_filter('wp_resource_hints', function (array $hints, string $relation): array {
    if ($relation === 'preconnect') {
        $hints[] = ['href' => 'https://fonts.googleapis.com'];
        $hints[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous'];
    }

    return $hints;
}, 10, 2);
