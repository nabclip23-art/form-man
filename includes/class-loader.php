<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

class Loader {

    public function auto_register_widgets($widgets_manager) {
        $widgets_dir = FORM_MAN_PATH . 'widgets/';

        if (!is_dir($widgets_dir)) return;

        $widget_folders = array_filter(glob($widgets_dir . '*'), 'is_dir');

        foreach ($widget_folders as $folder) {
            $folder_name = basename($folder);
            $file_path = $folder . '/' . $folder_name . '.php';

            if (file_exists($file_path)) {
                require_once $file_path;

                $class_name = str_replace(' ', '_', ucwords(str_replace('-', ' ', $folder_name)));
                $full_class_name = '\\Form_Man\\Widgets\\' . $class_name;

                if (class_exists($full_class_name)) {
                    // 🌟 ثبت استایل و اسکریپت ویجت
                    $this->register_widget_assets($folder, $folder_name);

                    $widgets_manager->register(new $full_class_name());
                }
            }
        }
    }

    /**
     * ثبت فایل‌های CSS و JS هر ویجت
     */
    private function register_widget_assets($folder, $folder_name) {
        $css_path = $folder . '/' . $folder_name . '.css';
        $js_path = $folder . '/' . $folder_name . '.js';

        if (file_exists($css_path)) {
            wp_register_style(
                'fm-' . $folder_name,
                FORM_MAN_URL . 'widgets/' . $folder_name . '/' . $folder_name . '.css',
                [],
                FORM_MAN_VERSION
            );
        }

        if (file_exists($js_path)) {
            wp_register_script(
                'fm-' . $folder_name,
                FORM_MAN_URL . 'widgets/' . $folder_name . '/' . $folder_name . '.js',
                ['jquery'],
                FORM_MAN_VERSION,
                true
            );
        }
    }
}
