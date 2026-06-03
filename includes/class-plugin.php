<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

class Plugin {

    private static $instance = null;

    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_core_dependencies();
        $this->init_hooks();
    }

    private function load_core_dependencies() {
        // فقط فایل‌های ضروری لود شوند
        require_once FORM_MAN_PATH . 'includes/class-jalali.php';
        require_once FORM_MAN_PATH . 'includes/class-database.php';
        require_once FORM_MAN_PATH . 'includes/class-integrations.php';
        require_once FORM_MAN_PATH . 'includes/class-ajax-handler.php';

        // فقط در صورت نیاز
        if (get_option('fm_zarinpal_merchant_id')) {
            require_once FORM_MAN_PATH . 'includes/class-payments.php';
        }

        if (is_admin()) {
            require_once FORM_MAN_PATH . 'admin/class-admin-menu.php';
        }
    }

    public function load_elementor_dependencies() {
        require_once FORM_MAN_PATH . 'includes/class-base-widget.php';
        require_once FORM_MAN_PATH . 'includes/class-loader.php';
    }

    private function init_hooks() {
        add_action('elementor/init', [$this, 'load_elementor_dependencies']);
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        add_action('elementor/frontend/after_register_scripts', [$this, 'register_widget_assets']);
        add_action('elementor/frontend/after_register_styles', [$this, 'register_widget_assets']);
        add_action('elementor/editor/before_enqueue_scripts', [$this, 'enqueue_editor_assets']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_assets']);
        add_action('init', [$this, 'load_textdomain']);
    }

    public function register_widgets($widgets_manager) {
        $loader = new Loader();
        $loader->auto_register_widgets($widgets_manager);
    }

    public function register_widget_assets() {
        $widgets_dir = FORM_MAN_PATH . 'widgets/';
        if (!is_dir($widgets_dir)) return;

        $widget_folders = array_filter(glob($widgets_dir . '*'), 'is_dir');

        foreach ($widget_folders as $folder) {
            $name = basename($folder);
            $css = $folder . '/' . $name . '.css';
            $js  = $folder . '/' . $name . '.js';

            if (file_exists($css)) {
                wp_register_style(
                    'fm-' . $name,
                    FORM_MAN_URL . 'widgets/' . $name . '/' . $name . '.css',
                    [],
                    FORM_MAN_VERSION
                );
            }

            if (file_exists($js)) {
                wp_register_script(
                    'fm-' . $name,
                    FORM_MAN_URL . 'widgets/' . $name . '/' . $name . '.js',
                    ['jquery'],
                    FORM_MAN_VERSION,
                    true
                );
            }
        }
    }

    public function enqueue_editor_assets() {
        $widgets_dir = FORM_MAN_PATH . 'widgets/';
        if (!is_dir($widgets_dir)) return;

        $widget_folders = array_filter(glob($widgets_dir . '*'), 'is_dir');
        foreach ($widget_folders as $folder) {
            $folder_name = basename($folder);
            $handle = 'fm-' . $folder_name;
            if (wp_style_is($handle, 'registered')) {
                wp_enqueue_style($handle);
            }
            if (wp_script_is($handle, 'registered')) {
                wp_enqueue_script($handle);
            }
        }
    }

    public function frontend_assets() {
        wp_localize_script('jquery', 'form_man_vars', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('form_man_nonce_action'),
        ]);
    }

    public function load_textdomain() {
        load_plugin_textdomain('form-man', false, dirname(FORM_MAN_BASENAME) . '/languages');
    }
}
