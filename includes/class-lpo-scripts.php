<?php
class LPO_Scripts {
    public static function init() {
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_scripts' ) );
    }
    public static function admin_scripts() {
        wp_enqueue_style( 'lpo-admin', LPO_URL . 'assets/css/admin.css', array(), LPO_VERSION );
        wp_enqueue_script( 'lpo-admin', LPO_URL . 'assets/js/admin.js', array('jquery'), LPO_VERSION, true );
    }
}
