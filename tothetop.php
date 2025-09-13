<?php
/**
 * Plugin Name:       ToTheTop
 * Plugin URI:        https://example.com/tothetop
 * Description:       Professional Scroll-to-Top button. Full settings (legacy + color picker + responsive sizes) and a dedicated Dashboard menu.
 * Version:           1.2.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Rajan Ahmed
 * License:           GPL-2.0-or-later
 * Text Domain:       tothetop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'TTT_VERSION', '1.2.0' );
define( 'TTT_FILE', __FILE__ );
define( 'TTT_DIR', plugin_dir_path( __FILE__ ) );
define( 'TTT_URL', plugin_dir_url( __FILE__ ) );

// Load translations
function ttt_load_textdomain() {
    load_plugin_textdomain( 'tothetop', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'ttt_load_textdomain' );

// Default options (legacy + new responsive sizes + color)
function ttt_default_options() {
    $defaults = array(
        'enabled'        => 1,
        'svg_color'      => '#111111',
        'svg_size'       => 44,   // legacy single size (kept for backward compatibility)
        'size_desktop'   => 44,
        'size_tablet'    => 36,
        'size_mobile'    => 28,
        'threshold'      => 300,
        'position'       => 'right',
        'offset_x'       => 20,
        'offset_y'       => 20,
        'show_mobile'    => 1,
    );
    if ( false === get_option( 'tothetop_options' ) ) {
        add_option( 'tothetop_options', $defaults );
    } else {
        // ensure new keys exist when upgrading
        $opts = get_option( 'tothetop_options', array() );
        $merged = array_merge( $defaults, $opts );
        update_option( 'tothetop_options', $merged );
    }
}
register_activation_hook( __FILE__, 'ttt_default_options' );

// Include admin
require_once TTT_DIR . 'includes/class-tothetop-admin.php';

// Enqueue frontend assets and localize settings (including inline svg content)
function ttt_enqueue_frontend() {
    $opts = get_option( 'tothetop_options', array() );
    if ( empty( $opts['enabled'] ) ) {
        return;
    }
    if ( wp_is_mobile() && empty( $opts['show_mobile'] ) ) {
        return;
    }

    wp_enqueue_style( 'ttt-style', TTT_URL . 'assets/css/tothetop.css', array(), TTT_VERSION );
    wp_enqueue_script( 'ttt-script', TTT_URL . 'assets/js/tothetop.js', array(), TTT_VERSION, true );

    $color     = isset( $opts['svg_color'] ) ? sanitize_text_field( $opts['svg_color'] ) : '#111111';
    $threshold = isset( $opts['threshold'] ) ? absint( $opts['threshold'] ) : 300;
    $pos       = ( isset( $opts['position'] ) && 'left' === $opts['position'] ) ? 'left' : 'right';
    $offset_x  = isset( $opts['offset_x'] ) ? absint( $opts['offset_x'] ) : 20;
    $offset_y  = isset( $opts['offset_y'] ) ? absint( $opts['offset_y'] ) : 20;
    $svg_path  = TTT_DIR . 'assets/svg/arrow-unique.svg';
    $svg_inline = file_exists( $svg_path ) ? file_get_contents( $svg_path ) : '';

    wp_localize_script( 'ttt-script', 'tttSettings', array(
        'sizeDesktop' => isset( $opts['size_desktop'] ) ? absint( $opts['size_desktop'] ) : 44,
        'sizeTablet'  => isset( $opts['size_tablet'] ) ? absint( $opts['size_tablet'] ) : 36,
        'sizeMobile'  => isset( $opts['size_mobile'] ) ? absint( $opts['size_mobile'] ) : 28,
        'legacySize'  => isset( $opts['svg_size'] ) ? absint( $opts['svg_size'] ) : 44,
        'color'       => $color,
        'threshold'   => $threshold,
        'position'    => $pos,
        'offsetX'     => $offset_x,
        'offsetY'     => $offset_y,
        'svgInline'   => $svg_inline,
        'ariaLabel'   => esc_attr__( 'Scroll to top', 'tothetop' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'ttt_enqueue_frontend' );

// Print button container in footer (so it's present on every page)
function ttt_print_button() {
    echo '<button id="ttt-button" class="ttt-button" aria-label="' . esc_attr__( 'Scroll to top', 'tothetop' ) . '" type="button"></button>';
}
add_action( 'wp_footer', 'ttt_print_button' );
