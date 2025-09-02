<?php
class LPO_LazyLoad {
    public static function init() {
        $opts = lpo_get_settings();
        if ( ! empty( $opts['enable_lazyload'] ) ) {
            // Hook into WordPress images
            add_filter( 'wp_get_attachment_image_attributes', array( __CLASS__, 'add_lazy_attribute' ), 10, 3 );
            add_filter( 'the_content', array( __CLASS__, 'filter_content_images' ) );
        }
    }

    // For images inserted via wp_get_attachment_image()
    public static function add_lazy_attribute( $attr, $attachment, $size ) {
        $attr['loading'] = 'lazy';
        return $attr;
    }

    // For images written directly in post content
    public static function filter_content_images( $content ) {
        if ( false === strpos( $content, '<img' ) ) {
            return $content;
        }

        // Add loading="lazy" if missing
        $content = preg_replace(
            '/<img(?![^>]+loading=)/',
            '<img loading="lazy"',
            $content
        );

        return $content;
    }
}
