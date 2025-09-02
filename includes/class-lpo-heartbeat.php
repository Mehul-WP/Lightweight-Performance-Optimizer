<?php
class LPO_Heartbeat {
    public static function init() {
        add_filter( 'heartbeat_settings', array( __CLASS__, 'modify' ) );
    }
    public static function modify( $settings ) {
        $opts = lpo_get_settings();
        $settings['interval'] = intval( $opts['heartbeat'] );
        return $settings;
    }
}
