<?php
/**
 * Plugin Name: WP Content Types
 * Description: A small, code-first framework for registering custom post types, taxonomies, and admin fields in WordPress.
 * Version: 0.1.0
 * Author: WP Content Types contributors
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-content-types
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WP_CONTENT_TYPES_VERSION', '0.1.0');
define('WP_CONTENT_TYPES_FILE', __FILE__);
define('WP_CONTENT_TYPES_DIR', plugin_dir_path(__FILE__));

require_once WP_CONTENT_TYPES_DIR . 'includes/helpers.php';
require_once WP_CONTENT_TYPES_DIR . 'includes/registry.php';
require_once WP_CONTENT_TYPES_DIR . 'admin/meta-boxes.php';

register_activation_hook(__FILE__, 'wpct_activate');
register_deactivation_hook(__FILE__, 'wpct_deactivate');

function wpct_activate() {
    wpct_register_all();
    flush_rewrite_rules();
}

function wpct_deactivate() {
    flush_rewrite_rules();
}

add_action('init', 'wpct_register_all', 99);
