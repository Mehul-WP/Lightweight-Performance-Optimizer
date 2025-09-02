<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function lpo_get_settings() {
    $defaults = array(
        'enable_cache' => 1,
        'enable_lazyload' => 1,
        'heartbeat' => 60
    );
    return wp_parse_args( get_option( 'lpo_settings', array() ), $defaults );
}
