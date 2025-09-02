<?php
class LPO_Admin {
    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register' ) );
    }
    public static function menu() {
        add_options_page(
            'Performance Optimizer',
            'Performance Optimizer',
            'manage_options',
            'lpo-settings',
            array( __CLASS__, 'settings_page' )
        );
    }
    public static function register() {
        register_setting(
            'lpo_settings_group',
            'lpo_settings',
            array(
                'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
            )
        );
    }
    public static function sanitize_settings( $input ) {
        $output = array();

        $output['enable_cache']    = isset( $input['enable_cache'] ) ? 1 : 0;
        $output['enable_lazyload'] = isset( $input['enable_lazyload'] ) ? 1 : 0;
        $output['heartbeat']       = isset( $input['heartbeat'] ) ? absint( $input['heartbeat'] ) : 60;

        return $output;
    }
    public static function settings_page() {
        $opts = lpo_get_settings();
        ?>
        <div class="wrap">
            <h1><?php _e( 'Lightweight Performance Optimizer', 'lightweight-performance-optimizer' ); ?></h1>

            <!-- Settings Form -->
            <form method="post" action="options.php">
                <?php settings_fields( 'lpo_settings_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th><?php _e( 'Enable Cache', 'lightweight-performance-optimizer' ); ?></th>
                        <td><input type="checkbox" name="lpo_settings[enable_cache]" value="1" <?php checked( $opts['enable_cache'], 1 ); ?>></td>
                    </tr>
                    <tr>
                        <th><?php _e( 'Enable Lazy Load', 'lightweight-performance-optimizer' ); ?></th>
                        <td><input type="checkbox" name="lpo_settings[enable_lazyload]" value="1" <?php checked( $opts['enable_lazyload'], 1 ); ?>></td>
                    </tr>
                    <tr>
                        <th><?php _e( 'Heartbeat Interval', 'lightweight-performance-optimizer' ); ?></th>
                        <td>
                            <select name="lpo_settings[heartbeat]">
                                <option value="0" <?php selected( $opts['heartbeat'], 0 ); ?>>
                                    <?php _e( 'Disabled', 'lightweight-performance-optimizer' ); ?>
                                </option>
                                <option value="15" <?php selected( $opts['heartbeat'], 15 ); ?>>15s</option>
                                <option value="30" <?php selected( $opts['heartbeat'], 30 ); ?>>30s</option>
                                <option value="60" <?php selected( $opts['heartbeat'], 60 ); ?>>60s</option>
                            </select>
                            <p class="description">
                                <?php _e( 'Choose how often WordPress sends heartbeat requests.', 'lightweight-performance-optimizer' ); ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>

            <!-- Clear Cache Form -->
            <h2><?php _e( 'Cache Management', 'lightweight-performance-optimizer' ); ?></h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'lpo_clear_cache', '_lpo_clear_cache_nonce' ); ?>
                <input type="hidden" name="action" value="lpo_clear_cache" />
                <?php submit_button( __( 'Clear Cache', 'lightweight-performance-optimizer' ), 'secondary', 'lpo_clear_cache' ); ?>
            </form>
        </div>
        <?php
    }
}
