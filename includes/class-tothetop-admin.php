<?php
/**
 * ToTheTop Admin: Settings page (main Dashboard menu)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'TTT_Admin' ) ) :

class TTT_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    public function add_menu() {
        add_menu_page(
            __( 'ToTheTop', 'tothetop' ),
            __( 'ToTheTop', 'tothetop' ),
            'manage_options',
            'tothetop',
            array( $this, 'render_page' ),
            'dashicons-arrow-up-alt2',
            60
        );
    }

    public function enqueue_assets( $hook ) {
        // Load color picker only on our settings page
        if ( $hook !== 'toplevel_page_tothetop' ) {
            return;
        }
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
    }

    public function register_settings() {
        register_setting( 'tothetop_group', 'tothetop_options', array( $this, 'sanitize_options' ) );

        add_settings_section(
            'ttt_main_section',
            __( 'Button Settings', 'tothetop' ),
            function() { echo '<p>' . esc_html__( 'Customize the SVG size(s) and color for your scroll-to-top button.', 'tothetop' ) . '</p>'; },
            'tothetop'
        );

        // Legacy + new fields
        add_settings_field( 'enabled', __( 'Enable button', 'tothetop' ), array( $this, 'field_enabled' ), 'tothetop', 'ttt_main_section' );
        add_settings_field( 'svg_size', __( 'SVG Size (px) — Legacy', 'tothetop' ), array( $this, 'field_svg_size' ), 'tothetop', 'ttt_main_section' );
        add_settings_field( 'size_desktop', __( 'Desktop Size (px)', 'tothetop' ), array( $this, 'field_size_desktop' ), 'tothetop', 'ttt_main_section' );
        add_settings_field( 'size_tablet', __( 'Tablet Size (px)', 'tothetop' ), array( $this, 'field_size_tablet' ), 'tothetop', 'ttt_main_section' );
        add_settings_field( 'size_mobile', __( 'Mobile Size (px)', 'tothetop' ), array( $this, 'field_size_mobile' ), 'tothetop', 'ttt_main_section' );
        add_settings_field( 'svg_color', __( 'SVG Color (HEX)', 'tothetop' ), array( $this, 'field_color' ), 'tothetop', 'ttt_main_section' );

        add_settings_section(
            'ttt_behavior_section',
            __( 'Behavior & Position', 'tothetop' ),
            function() { echo '<p>' . esc_html__( 'When and where the button appears.', 'tothetop' ) . '</p>'; },
            'tothetop'
        );

        add_settings_field( 'threshold', __( 'Show after scroll (px)', 'tothetop' ), array( $this, 'field_threshold' ), 'tothetop', 'ttt_behavior_section' );
        add_settings_field( 'position', __( 'Position', 'tothetop' ), array( $this, 'field_position' ), 'tothetop', 'ttt_behavior_section' );
        add_settings_field( 'offset_x', __( 'Horizontal offset (px)', 'tothetop' ), array( $this, 'field_offset_x' ), 'tothetop', 'ttt_behavior_section' );
        add_settings_field( 'offset_y', __( 'Vertical offset (px)', 'tothetop' ), array( $this, 'field_offset_y' ), 'tothetop', 'ttt_behavior_section' );
        add_settings_field( 'show_mobile', __( 'Show on mobile', 'tothetop' ), array( $this, 'field_show_mobile' ), 'tothetop', 'ttt_behavior_section' );
    }

    public function sanitize_options( $input ) {
        $output = get_option( 'tothetop_options', array() );

        $output['enabled']   = isset( $input['enabled'] ) ? 1 : 0;
        $output['svg_size']  = isset( $input['svg_size'] ) ? max( 16, min( absint( $input['svg_size'] ), 160 ) ) : 44;
        $output['size_desktop'] = isset( $input['size_desktop'] ) ? max( 16, min( absint( $input['size_desktop'] ), 160 ) ) : 44;
        $output['size_tablet']  = isset( $input['size_tablet'] ) ? max( 16, min( absint( $input['size_tablet'] ), 160 ) ) : 36;
        $output['size_mobile']  = isset( $input['size_mobile'] ) ? max( 12, min( absint( $input['size_mobile'] ), 120 ) ) : 28;

        if ( isset( $input['svg_color'] ) && is_string( $input['svg_color'] ) ) {
            $output['svg_color'] = sanitize_text_field( $input['svg_color'] );
            // simple HEX validation
            if ( ! preg_match( '/^#([A-Fa-f0-9]{3}){1,2}$/', $output['svg_color'] ) ) {
                $output['svg_color'] = '#111111';
            }
        } else {
            $output['svg_color'] = '#111111';
        }

        $output['threshold'] = isset( $input['threshold'] ) ? min( 2000, absint( $input['threshold'] ) ) : 300;
        $output['position']  = ( isset( $input['position'] ) && 'left' === $input['position'] ) ? 'left' : 'right';
        $output['offset_x']  = isset( $input['offset_x'] ) ? min( 200, absint( $input['offset_x'] ) ) : 20;
        $output['offset_y']  = isset( $input['offset_y'] ) ? min( 200, absint( $input['offset_y'] ) ) : 20;
        $output['show_mobile'] = isset( $input['show_mobile'] ) ? 1 : 0;

        return $output;
    }

    public function render_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $options = get_option( 'tothetop_options', array() );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'ToTheTop Settings', 'tothetop' ); ?></h1>
            <p><?php esc_html_e( 'Use the controls below to change the SVG size(s) & color. All fields include validation for security.', 'tothetop' ); ?></p>

            <form action="options.php" method="post">
                <?php
                settings_fields( 'tothetop_group' );
                do_settings_sections( 'tothetop' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    // Field callbacks (render inputs)
    public function field_enabled() {
        $opts = get_option( 'tothetop_options', array() );
        ?>
        <label><input type="checkbox" name="tothetop_options[enabled]" value="1" <?php checked( ! empty( $opts['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable the scroll-to-top button', 'tothetop' ); ?></label>
        <?php
    }

    public function field_svg_size() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['svg_size'] ) ? absint( $opts['svg_size'] ) : 44;
        echo '<input type="number" min="16" max="160" name="tothetop_options[svg_size]" value="' . esc_attr( $val ) . '" />';
        echo '<p class="description">' . esc_html__( 'Legacy single size (kept for backward compatibility). Prefer using the responsive sizes below.', 'tothetop' ) . '</p>';
    }

    public function field_size_desktop() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['size_desktop'] ) ? absint( $opts['size_desktop'] ) : 44;
        echo '<input type="number" min="16" max="160" name="tothetop_options[size_desktop]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_size_tablet() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['size_tablet'] ) ? absint( $opts['size_tablet'] ) : 36;
        echo '<input type="number" min="12" max="160" name="tothetop_options[size_tablet]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_size_mobile() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['size_mobile'] ) ? absint( $opts['size_mobile'] ) : 28;
        echo '<input type="number" min="12" max="120" name="tothetop_options[size_mobile]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_color() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['svg_color'] ) ? $opts['svg_color'] : '#111111';
        echo '<input type="text" class="ttt-color-field" name="tothetop_options[svg_color]" value="' . esc_attr( $val ) . '" data-default-color="#111111" />';
        echo '<script>jQuery(document).ready(function($){$(".ttt-color-field").wpColorPicker();});</script>';
    }

    public function field_threshold() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['threshold'] ) ? absint( $opts['threshold'] ) : 300;
        echo '<input type="number" min="0" max="2000" name="tothetop_options[threshold]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_position() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = ( isset( $opts['position'] ) && 'left' === $opts['position'] ) ? 'left' : 'right';
        echo '<select name="tothetop_options[position]"><option value="right" ' . selected( 'right', $val, false ) . '>Right</option><option value="left" ' . selected( 'left', $val, false ) . '>Left</option></select>';
    }

    public function field_offset_x() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['offset_x'] ) ? absint( $opts['offset_x'] ) : 20;
        echo '<input type="number" min="0" max="200" name="tothetop_options[offset_x]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_offset_y() {
        $opts = get_option( 'tothetop_options', array() );
        $val  = isset( $opts['offset_y'] ) ? absint( $opts['offset_y'] ) : 20;
        echo '<input type="number" min="0" max="200" name="tothetop_options[offset_y]" value="' . esc_attr( $val ) . '" />';
    }

    public function field_show_mobile() {
        $opts = get_option( 'tothetop_options', array() );
        echo '<label><input type="checkbox" name="tothetop_options[show_mobile]" value="1" ' . checked( ! empty( $opts['show_mobile'] ), 1, false ) . ' /> Display on mobile devices</label>';
    }
}

endif;

new TTT_Admin();
