<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class LPO {
    public static function init() {
        require_once LPO_PATH . 'includes/class-lpo-cache.php';
        require_once LPO_PATH . 'includes/class-lpo-lazyload.php';
        require_once LPO_PATH . 'includes/class-lpo-heartbeat.php';
        require_once LPO_PATH . 'includes/class-lpo-admin.php';
        require_once LPO_PATH . 'includes/class-lpo-scripts.php';
        require_once LPO_PATH . 'includes/class-lpo-functions.php';

        LPO_Cache::init();
        LPO_LazyLoad::init();
        LPO_Heartbeat::init();
        LPO_Admin::init();
        LPO_Scripts::init();

        // initialize utility functions (admin_post handler + notices)
        if ( class_exists( 'LPO_Functions' ) ) {
            LPO_Functions::init();
        }
    }
}
