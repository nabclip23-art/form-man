<?php
/**
 * Plugin Name: فرم من (Form Man)
 * Plugin URI: https://posthe.ir/
 * Description: فرم‌ساز پیشرفته و حرفه‌ای با интеграция کامل با المنتور.
 * Version: 1.0.0
 * Author: پوسته وردپرس
 * Author URI: https://posthe.ir/
 * License: Rastchin Marketplace License
 * Text Domain: form-man
 * Domain Path: /languages
 * Requires Plugins: elementor
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

// تعریف ثابت‌های اصلی پلاگین
define('FORM_MAN_VERSION', '1.0.0');
define('FORM_MAN_PATH', plugin_dir_path(__FILE__));
define('FORM_MAN_URL', plugin_dir_url(__FILE__));
define('FORM_MAN_BASENAME', plugin_basename(__FILE__));

// لود کردن فایل‌های هسته
require_once FORM_MAN_PATH . 'includes/helpers.php';
require_once FORM_MAN_PATH . 'includes/class-plugin.php';

// پاس دادن آدرس AJAX به جاوااسکریپت
add_action('wp_enqueue_scripts', function() {
    wp_localize_script('jquery', 'form_man_vars', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('form_man_nonce_action'),
    ]);
});


// اجرای پلاگین
function form_man_run() {
    // بررسی وجود المنتور
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', 'form_man_missing_elementor_notice' );
        return;
    }

    // شروع کار پلاگین
    \Form_Man\Includes\Plugin::instance();
}
add_action('plugins_loaded', 'form_man_run');

// پیام خطا در صورت نبود المنتور
function form_man_missing_elementor_notice() {
    echo '<div class="notice notice-error"><p>';
    echo __('پلاگین <strong>فرم من</strong> برای کار کردن به <strong>المنتور</strong> نیاز دارد.', 'form-man');
    echo '</p></div>';
}
