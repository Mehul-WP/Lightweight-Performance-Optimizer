<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LPO_Functions {

    public static function init() {
        // Handle the clear cache POST (for logged-in admins)
        add_action( 'admin_post_lpo_clear_cache', array( __CLASS__, 'handle_clear_cache' ) );

        // Show admin notice after redirect
        add_action( 'admin_notices', array( __CLASS__, 'cache_notice' ) );
    }

    public static function handle_clear_cache() {
        // Capability check
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'Unauthorized', 'lightweight-performance-optimizer' ) );
        }

        // Verify nonce
        $nonce = isset( $_POST['_lpo_clear_cache_nonce'] ) ? wp_unslash( $_POST['_lpo_clear_cache_nonce'] ) : '';
        if ( ! wp_verify_nonce( $nonce, 'lpo_clear_cache' ) ) {
            wp_die( __( 'Security check failed.', 'lightweight-performance-optimizer' ) );
        }

        // Clear cache using your cache class if available
        if ( class_exists( 'LPO_Cache' ) && method_exists( 'LPO_Cache', 'clear_cache' ) ) {
            LPO_Cache::clear_cache();
        } else {
            // fallback: remove files from LPO_CACHE_DIR
            $dir = defined( 'LPO_CACHE_DIR' ) ? LPO_CACHE_DIR : WP_CONTENT_DIR . '/cache/lpo/';
            if ( is_dir( $dir ) ) {
                foreach ( glob( trailingslashit( $dir ) . '*' ) as $file ) {
                    if ( is_file( $file ) ) {
                        @unlink( $file );
                    }
                }
            }
        }

        // Redirect back with success flag
        $redirect = wp_get_referer() ? wp_get_referer() : admin_url( 'options-general.php?page=lpo-settings' );
        $redirect = add_query_arg( 'lpo_cache_cleared', '1', $redirect );
        wp_safe_redirect( $redirect );
        exit;
    }

    public static function cache_notice() {
        if ( isset( $_GET['lpo_cache_cleared'] ) && '1' === $_GET['lpo_cache_cleared'] ) {
            printf(
                '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
                esc_html__( 'Cache cleared successfully!', 'lightweight-performance-optimizer' )
            );
        }
    }
}