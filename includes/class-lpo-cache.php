<?php
class LPO_Cache {
    public static function init() {
        add_action( 'save_post', array( __CLASS__, 'clear_cache' ) );
    }
    public static function clear_cache() {
        $dir = LPO_CACHE_DIR;
        if ( is_dir( $dir ) ) {
            foreach ( glob( $dir . '*', GLOB_MARK ) as $file ) {
                if ( is_file( $file ) ) unlink( $file );
            }
        }
    }
}
