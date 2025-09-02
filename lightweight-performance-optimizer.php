<?php
/**
 * Plugin Name: Lightweight Performance Optimizer
 * Plugin URI: https://wordpress.org/plugins/lightweight-performance-optimizer/
 * Description: Speed up your WordPress site with simple caching, image lazy load, and heartbeat control.
 * Version: 1.0.0
 * Author: Mehul L.
 * Author URI: https://profiles.wordpress.org/mehulgitech/
 * License: GPL2
 * Text Domain: lightweight-performance-optimizer
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'LPO_VERSION', '1.0.0' );
define( 'LPO_PATH', plugin_dir_path( __FILE__ ) );
define( 'LPO_URL', plugin_dir_url( __FILE__ ) );
define( 'LPO_CACHE_DIR', WP_CONTENT_DIR . '/cache/lpo/' );

// ❌ Removed load_plugin_textdomain() – WordPress.org handles translations automatically

// Includes
require_once LPO_PATH . 'includes/functions.php';
require_once LPO_PATH . 'includes/class-lpo.php';

// Init plugin
add_action( 'plugins_loaded', array( 'LPO', 'init' ) );