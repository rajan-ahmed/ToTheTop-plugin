<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Add ToTheTop Menu in Dashboard (not under Settings)
function tothetop_add_admin_menu() {
    add_menu_page(
        __( 'ToTheTop Settings', 'tothetop' ),
        'ToTheTop',
        'manage_options',
        'tothetop',
        'tothetop_render_admin_page',
        'dashicons-arrow-up-alt',
        80
    );
}
add_action( 'admin_menu', 'tothetop_add_admin_menu' );

// Register plugin settings
function tothetop_register_settings() {
    register_setting( 'tothetop_settings_group', 'tothetop_settings' );
}
add_action( 'admin_init', 'tothetop_register_settings' );

// Render settings page
function tothetop_render_admin_page() {
    $options = get_option( 'tothetop_settings' );
    ?>
    <div class="wrap">
        <h1><?php _e( 'ToTheTop Settings', 'tothetop' ); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'tothetop_settings_group' ); ?>
            <h2>Button Settings</h2>
            <label>
                <input type="checkbox" name="tothetop_settings[enabled]" value="1" <?php checked(1, isset($options['enabled']) ? $options['enabled'] : 1); ?> />
                <?php _e('Enable the scroll-to-top button', 'tothetop'); ?>
            </label>
            <br><br>
            <label>SVG Size (px): <input type="number" name="tothetop_settings[svg_size]" value="<?php echo esc_attr($options['svg_size'] ?? 44); ?>" min="16" max="160" /></label><br><br>
            <label>Tablet Size (px): <input type="number" name="tothetop_settings[svg_size_tablet]" value="<?php echo esc_attr($options['svg_size_tablet'] ?? 40); ?>" min="16" max="160" /></label><br><br>
            <label>Mobile Size (px): <input type="number" name="tothetop_settings[svg_size_mobile]" value="<?php echo esc_attr($options['svg_size_mobile'] ?? 36); ?>" min="16" max="160" /></label><br><br>
            <label>SVG Color: <input type="text" class="color-field" name="tothetop_settings[svg_color]" value="<?php echo esc_attr($options['svg_color'] ?? '#111111'); ?>" /></label><br><br>

            <h2>Behavior & Position</h2>
            <label>Show after scroll (px): <input type="number" name="tothetop_settings[scroll_offset]" value="<?php echo esc_attr($options['scroll_offset'] ?? 300); ?>" /></label><br><br>
            <label>Position:
                <select name="tothetop_settings[position]">
                    <option value="right" <?php selected($options['position'] ?? '', 'right'); ?>>Right</option>
                    <option value="left" <?php selected($options['position'] ?? '', 'left'); ?>>Left</option>
                </select>
            </label><br><br>
            <label>Horizontal offset (px): <input type="number" name="tothetop_settings[offset_x]" value="<?php echo esc_attr($options['offset_x'] ?? 20); ?>" /></label><br><br>
            <label>Vertical offset (px): <input type="number" name="tothetop_settings[offset_y]" value="<?php echo esc_attr($options['offset_y'] ?? 20); ?>" /></label><br><br>
            <label>
                <input type="checkbox" name="tothetop_settings[show_mobile]" value="1" <?php checked(1, $options['show_mobile'] ?? 1); ?> />
                <?php _e('Display on mobile devices', 'tothetop'); ?>
            </label>

            <?php submit_button(); ?>
        </form>
    </div>
    <script>
    jQuery(document).ready(function($){
        $('.color-field').wpColorPicker();
    });
    </script>
    <?php
}
?>
