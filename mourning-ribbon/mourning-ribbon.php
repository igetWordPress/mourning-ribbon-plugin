<?php
/**
 * Plugin Name: Mourning Ribbon & Desaturate
 * Plugin URI: https://example.com/
 * Description: Adds grayscale mode and mourning ribbon with configurable settings.
 * Version: 1.0.3
 * Author: ChatGPT
 * License: GPL2
 */

if (!defined('ABSPATH')) exit;

class MourningRibbonPlugin {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('wp_head', [$this, 'output_styles']);
        add_action('wp_footer', [$this, 'output_ribbon']);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
    }

    public function add_admin_menu() {
        add_options_page(
            __('Mourning Ribbon Settings', 'mourning-ribbon'),
            __('Mourning Ribbon', 'mourning-ribbon'),
            'manage_options',
            'mourning-ribbon-settings',
            [$this, 'settings_page']
        );
    }

    public function register_settings() {
        register_setting('mourning_ribbon_options', 'mourning_ribbon_enabled');
        register_setting('mourning_ribbon_options', 'mourning_ribbon_image');
        register_setting('mourning_ribbon_options', 'mourning_ribbon_grayscale');
    }

    public function admin_assets($hook) {
        if ($hook !== 'settings_page_mourning-ribbon-settings') return;
        wp_enqueue_media();
        wp_enqueue_script('mourning-ribbon-admin', plugin_dir_url(__FILE__) . 'mourning-ribbon-admin.js', ['jquery'], null, true);
    }

    public function settings_page() { ?>
        <div class="wrap">
            <h1><?php _e('Mourning Ribbon Settings', 'mourning-ribbon'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields('mourning_ribbon_options'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Enable Mourning Mode</th>
                        <td><input type="checkbox" name="mourning_ribbon_enabled" value="1" <?php checked(1, get_option('mourning_ribbon_enabled'), true); ?>></td>
                    </tr>
                    <tr>
                        <th scope="row">Enable Grayscale</th>
                        <td><input type="checkbox" name="mourning_ribbon_grayscale" value="1" <?php checked(1, get_option('mourning_ribbon_grayscale'), true); ?>></td>
                    </tr>
                    <tr>
                        <th scope="row">Ribbon Image</th>
                        <td>
                            <input type="text" name="mourning_ribbon_image" id="mourning_ribbon_image" value="<?php echo esc_attr(get_option('mourning_ribbon_image')); ?>" style="width:60%;">
                            <button type="button" class="button" id="upload_ribbon_image_button">Upload Image</button>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
    <?php }

    public function output_styles() {
        if (!get_option('mourning_ribbon_enabled')) return;
        if (get_option('mourning_ribbon_grayscale')) {
            echo '<style>html{filter:grayscale(0.7)!important;-webkit-filter:grayscale(0.7)!important;}</style>';
        }
    }

    public function output_ribbon() {
        if (!get_option('mourning_ribbon_enabled')) return;
        $img = esc_url(get_option('mourning_ribbon_image'));
        if ($img) {
            echo '<div style="position:fixed;top:0px;right:0px;z-index:9999;"><img src="' . $img . '" alt="Mourning Ribbon" style="width:120px;opacity:0.9;"></div>';
        }
    }
}

new MourningRibbonPlugin();
