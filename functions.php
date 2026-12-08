<?php
/**
 * Bootstrap the theme.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

define('FC_VERSION', '1.0.0');

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/assets.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/meta.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/registration.php';
require_once get_template_directory() . '/inc/editor.php';
require_once get_template_directory() . '/inc/demo-content.php';
