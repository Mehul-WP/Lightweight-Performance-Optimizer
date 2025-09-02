<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit();
}
delete_option( 'lpo_settings' );
$lpo_cache = WP_CONTENT_DIR . '/cache/lpo/';
if ( is_dir( $lpo_cache ) ) {
    foreach ( glob( $lpo_cache . '*', GLOB_MARK ) as $file ) {
        if ( is_file( $file ) ) unlink( $file );
    }
    @rmdir( $lpo_cache );
}
