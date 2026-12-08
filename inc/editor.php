<?php
/**
 * Editor styles so the block editor matches the front end typography.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

add_action('after_setup_theme', function (): void {
    add_theme_support('editor-styles');
    add_editor_style('assets/css/base.css');
});

add_filter('block_editor_settings_all', function (array $settings): array {
    $settings['styles'][] = ['css' => ':root { --font-family: "Plus Jakarta Sans", system-ui, sans-serif; }'];

    return $settings;
});
